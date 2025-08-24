<?php

namespace App\Http\Controllers;

use App\Models\LeadPurchase;
use App\Models\Lawyer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierController;

class StripeWebhookController extends CashierController
{
    /**
     * Handle a Stripe webhook.
     */
    public function handleCheckoutSessionCompleted(array $payload)
    {
        $session = $payload['data']['object'];
        
        if (isset($session['metadata']['purchase_id'])) {
            $purchase = LeadPurchase::find($session['metadata']['purchase_id']);
            
            if ($purchase && $purchase->payment_status === 'pending') {
                $purchase->update([
                    'payment_status' => 'completed',
                    'stripe_payment_intent_id' => $session['payment_intent'] ?? null,
                ]);
                
                // Increment lead purchase count
                $purchase->lead->increment('purchase_count');
            }
        }
    }
    
    /**
     * Handle payment failed webhook
     */
    public function handlePaymentIntentPaymentFailed(array $payload)
    {
        $paymentIntent = $payload['data']['object'];
        
        if (isset($paymentIntent['metadata']['purchase_id'])) {
            $purchase = LeadPurchase::find($paymentIntent['metadata']['purchase_id']);
            
            if ($purchase) {
                $purchase->update([
                    'payment_status' => 'failed',
                ]);
            }
        }
    }

    /**
     * Handle subscription created webhook
     */
    public function handleCustomerSubscriptionCreated(array $payload)
    {
        
        $subscription = $payload['data']['object'];
        
        try {
            // Find the lawyer by Stripe customer ID
            $lawyer = Lawyer::where('stripe_id', $subscription['customer'])->first();
            
            if ($lawyer) {
                Log::info('Subscription created for lawyer', [
                    'lawyer_id' => $lawyer->id,
                    'subscription_id' => $subscription['id'],
                    'plan' => $subscription['items']['data'][0]['price']['id'] ?? 'unknown'
                ]);
                
                // Create Cashier subscription
                $subscriptionType = $subscription['metadata']['subscription_type'] ?? 'main_plan';
                
                $lawyer->subscriptions()->create([
                    'type' => $subscriptionType,
                    'stripe_id' => $subscription['id'],
                    'stripe_status' => $subscription['status'],
                    'stripe_price' => $subscription['items']['data'][0]['price']['id'] ?? null,
                    'quantity' => $subscription['items']['data'][0]['quantity'] ?? 1,
                    'trial_ends_at' => isset($subscription['trial_end']) ? 
                        \Carbon\Carbon::createFromTimestamp($subscription['trial_end']) : null,
                    'ends_at' => null,
                ]);

                // Update/create custom subscription for admin panel (only for main plans)
                if ($subscriptionType === 'main_plan') {
                    $priceId = $subscription['items']['data'][0]['price']['id'] ?? null;
                    $planInfo = $this->getPlanInfoFromPriceId($priceId);
                    
                    // Update or create custom subscription
                    $lawyer->subscription()->updateOrCreate(
                        ['lawyer_id' => $lawyer->id],
                        [
                            'plan_type' => $planInfo['plan_type'] ?? 'starter',
                            'monthly_price' => $planInfo['price'] ?? 0,
                            'yearly_price' => 0,
                            'allowed_cities' => ['Main plan coverage'],
                            'lead_limit' => $this->extractLeadLimit($planInfo['features'] ?? []),
                            'is_active' => true,
                            'starts_at' => now(),
                            'ends_at' => null,
                            'stripe_subscription_id' => $subscription['id'],
                            'stripe_customer_id' => $subscription['customer'],
                            'stripe_product_id' => $planInfo['stripe_product_id'] ?? null,
                            'billing_cycle' => $planInfo['billing_cycle'] ?? 'monthly',
                            'features' => $planInfo['features'] ?? [],
                        ]
                    );
                }
            } else {
                Log::warning('Lawyer not found for subscription', [
                    'customer_id' => $subscription['customer'],
                    'subscription_id' => $subscription['id']
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error handling subscription created webhook', [
                'error' => $e->getMessage(),
                'subscription_id' => $subscription['id']
            ]);
        }
    }

    /**
     * Handle subscription updated webhook
     */
    public function handleCustomerSubscriptionUpdated(array $payload)
    {
        $subscription = $payload['data']['object'];
        
        try {
            $lawyer = Lawyer::where('stripe_id', $subscription['customer'])->first();
            
            if ($lawyer) {
                Log::info('Subscription updated for lawyer', [
                    'lawyer_id' => $lawyer->id,
                    'subscription_id' => $subscription['id'],
                    'status' => $subscription['status']
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error handling subscription updated webhook', [
                'error' => $e->getMessage(),
                'subscription_id' => $subscription['id']
            ]);
        }
    }

    /**
     * Handle subscription deleted webhook
     */
    public function handleCustomerSubscriptionDeleted(array $payload)
    {
        $subscription = $payload['data']['object'];
        
        try {
            $lawyer = Lawyer::where('stripe_id', $subscription['customer'])->first();
            
            if ($lawyer) {
                Log::info('Subscription cancelled for lawyer', [
                    'lawyer_id' => $lawyer->id,
                    'subscription_id' => $subscription['id']
                ]);
                
                // Any additional cleanup logic can go here
            }
        } catch (\Exception $e) {
            Log::error('Error handling subscription deleted webhook', [
                'error' => $e->getMessage(),
                'subscription_id' => $subscription['id']
            ]);
        }
    }

    /**
     * Handle invoice payment succeeded webhook
     */
    public function handleInvoicePaymentSucceeded(array $payload)
    {
        $invoice = $payload['data']['object'];
        
        try {
            $lawyer = Lawyer::where('stripe_id', $invoice['customer'])->first();
            
            if ($lawyer) {
                Log::info('Invoice payment succeeded for lawyer', [
                    'lawyer_id' => $lawyer->id,
                    'invoice_id' => $invoice['id'],
                    'amount' => $invoice['amount_paid']
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error handling invoice payment succeeded webhook', [
                'error' => $e->getMessage(),
                'invoice_id' => $invoice['id']
            ]);
        }
    }

    /**
     * Handle invoice payment failed webhook
     */
    public function handleInvoicePaymentFailed(array $payload)
    {
        $invoice = $payload['data']['object'];
        
        try {
            $lawyer = Lawyer::where('stripe_id', $invoice['customer'])->first();
            
            if ($lawyer) {
                Log::warning('Invoice payment failed for lawyer', [
                    'lawyer_id' => $lawyer->id,
                    'invoice_id' => $invoice['id'],
                    'amount' => $invoice['amount_due']
                ]);
                
                // Could send notification to lawyer about failed payment
            }
        } catch (\Exception $e) {
            Log::error('Error handling invoice payment failed webhook', [
                'error' => $e->getMessage(),
                'invoice_id' => $invoice['id']
            ]);
        }
    }

    protected function getPlanInfoFromPriceId(string $priceId): array
    {
        $plans = \App\Models\Subscription::getStripeProductMapping();
        
        foreach ($plans as $planKey => $planData) {
            if (isset($planData['stripe_price_id']) && $planData['stripe_price_id'] === $priceId) {
                return $planData;
            }
        }
        
        return ['plan_type' => 'starter', 'price' => 0, 'features' => []];
    }

    protected function extractLeadLimit(array $features): int
    {
        foreach ($features as $feature) {
            if (str_contains($feature, '_lead_previews')) {
                return (int) str_replace(['_lead_previews'], '', $feature);
            }
        }
        return 20;
    }
}