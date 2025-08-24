<?php

namespace App\Models;

use Laravel\Cashier\Subscription as CashierSubscriptionBase;

class CashierSubscription extends CashierSubscriptionBase
{
    protected $table = 'cashier_subscriptions';
    
    protected $fillable = [
        'billable_id',
        'billable_type', 
        'type',
        'stripe_id',
        'stripe_status',
        'stripe_price',
        'quantity',
        'trial_ends_at',
        'ends_at'
    ];

    /**
     * Get the subscription items for the subscription.
     */
    public function items()
    {
        return $this->hasMany(\App\Models\CashierSubscriptionItem::class, 'subscription_id');
    }
}