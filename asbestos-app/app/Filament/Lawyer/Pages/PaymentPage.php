<?php

namespace App\Filament\Lawyer\Pages;

use App\Models\LeadPurchase;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class PaymentPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static string $view = 'filament.lawyer.pages.payment';
    
    protected static ?string $navigationLabel = 'Payment';
    
    protected static bool $shouldRegisterNavigation = false; // Hide from navigation

    public ?LeadPurchase $purchase = null;

    public function mount(): void
    {
        $purchaseId = request('purchase');
        
        if ($purchaseId) {
            $this->purchase = LeadPurchase::where('id', $purchaseId)
                ->where('lawyer_id', Auth::guard('lawyer')->id())
                ->where('payment_status', 'pending')
                ->first();
        }
        
        if (!$this->purchase) {
            redirect()->route('filament.lawyer.resources.leads.index');
            return;
        }
    }

    public function getHeading(): string
    {
        return 'Complete Payment';
    }
    
    public function getSubheading(): string
    {
        return 'Complete your payment to access the lead details';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('payWithStripe')
                ->label('Pay with Stripe')
                ->icon('heroicon-m-credit-card')
                ->color('success')
                ->action(function () {
                    $lawyer = Auth::guard('lawyer')->user();
                    
                    try {
                        // Create Stripe Checkout Session
                        $checkout = $lawyer->checkoutCharge(
                            (int)($this->purchase->purchase_price * 100), // Amount in cents
                            'Lead Access - ' . $this->purchase->lead->city,
                            1, // Quantity
                            [
                                'success_url' => route('filament.lawyer.pages.payment-success-page', ['purchase' => $this->purchase->id]),
                                'cancel_url' => route('filament.lawyer.pages.payment-page', ['purchase' => $this->purchase->id]),
                                'metadata' => [
                                    'purchase_id' => $this->purchase->id,
                                    'lead_id' => $this->purchase->lead_id,
                                    'lawyer_id' => $lawyer->id,
                                ],
                            ]
                        );

                        return redirect($checkout->url);
                        
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Payment Error')
                            ->body('There was an error processing your payment: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
                
            Action::make('cancel')
                ->label('Cancel Payment')
                ->icon('heroicon-m-x-mark')
                ->color('gray')
                ->action(function () {
                    // Delete pending purchase
                    $this->purchase->delete();
                    
                    return redirect()->route('filament.lawyer.resources.leads.index');
                }),
        ];
    }
}