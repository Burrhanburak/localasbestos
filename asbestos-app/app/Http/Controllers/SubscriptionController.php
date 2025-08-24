<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Exceptions\IncompletePayment;

class SubscriptionController extends Controller
{
    public function createCheckoutSession(Request $request)
    {
        $request->validate([
            'stripe_price_id' => 'required|string',
            'plan_type' => 'required|string',
        ]);

        // Determine subscription type based on plan
        $subscriptionType = $this->getSubscriptionType($request->plan_type);

        $lawyer = Auth::guard('lawyer')->user();
        
        if (!$lawyer) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $priceId = $request->stripe_price_id; // This is now the actual Stripe price ID
            $planType = $request->plan_type;


            $checkoutSession = $lawyer->newSubscription($subscriptionType, $priceId)
                ->checkout([
                    'success_url' => route('subscription.success') . '?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('subscription.cancel'),
                    'metadata' => [
                        'lawyer_id' => $lawyer->id,
                        'plan_type' => $planType,
                        'subscription_type' => $subscriptionType,
                    ],
                ]);

            return response()->json([
                'success' => true,
                'checkout_url' => $checkoutSession->url,
                'session_id' => $checkoutSession->id
            ]);

        } catch (IncompletePayment $exception) {
            return response()->json([
                'error' => 'Payment incomplete',
                'message' => $exception->getMessage()
            ], 400);
        } catch (\Exception $e) {
            Log::error('Subscription checkout error: ' . $e->getMessage(), [
                'lawyer_id' => $lawyer->id,
                'stripe_price_id' => $stripePriceId ?? null,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Checkout session creation failed',
                'message' => 'Please try again or contact support'
            ], 500);
        }
    }

    public function handleSuccess(Request $request)
    {
        $sessionId = $request->get('session_id');
        
        if (!$sessionId) {
            return redirect()->route('filament.lawyer.pages.subscription-page')
                ->with('error', 'Invalid session');
        }

        try {
            // Retrieve the checkout session from Stripe
            $stripe = new \Stripe\StripeClient(config('cashier.secret'));
            $session = $stripe->checkout->sessions->retrieve($sessionId);
            
            if ($session->payment_status === 'paid') {
                return redirect()->route('filament.lawyer.pages.subscription-page')
                    ->with('success', 'Subscription activated successfully!');
            }

        } catch (\Exception $e) {
            Log::error('Subscription success handling error: ' . $e->getMessage(), [
                'session_id' => $sessionId
            ]);
        }

        return redirect()->route('filament.lawyer.pages.subscription-page')
            ->with('error', 'There was an issue with your subscription. Please contact support.');
    }

    public function handleCancel()
    {
        return redirect()->route('filament.lawyer.pages.subscription-page')
            ->with('info', 'Subscription checkout was cancelled');
    }

    public function cancelSubscription(Request $request)
    {
        $lawyer = Auth::guard('lawyer')->user();
        
        if (!$lawyer) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $subscription = $lawyer->subscription('default');
            
            if ($subscription && $subscription->active()) {
                $subscription->cancel();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Subscription cancelled successfully'
                ]);
            }

            return response()->json([
                'error' => 'No active subscription found'
            ], 404);

        } catch (\Exception $e) {
            Log::error('Subscription cancellation error: ' . $e->getMessage(), [
                'lawyer_id' => $lawyer->id
            ]);

            return response()->json([
                'error' => 'Failed to cancel subscription',
                'message' => 'Please try again or contact support'
            ], 500);
        }
    }

    protected function getSubscriptionType(string $planType): string
    {
        return match($planType) {
            'starter', 'professional', 'premium', 'enterprise' => 'main_plan',
            'small_firm', 'mid_size_firm', 'large_firm' => 'firm_addon',
            'featured_listing', 'subdomain_branding', 'seo_power_pack' => 'service_addon',
            default => 'default'
        };
    }
}