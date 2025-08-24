<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;

class Lawyer extends Authenticatable
{
    use Notifiable, Billable;

    /**
     * Get the subscriptions for the lawyer.
     */
    public function subscriptions()
    {
        return $this->morphMany(\App\Models\CashierSubscription::class, 'billable')->orderBy('created_at', 'desc');
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city_id',
        'state_id',
        'category',
        'bar_number',
        'specialization',
        'zip',
        'country',
        'avatar',
        'slug',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class);
    }

    public function leadPurchases(): HasMany
    {
        return $this->hasMany(LeadPurchase::class);
    }

    public function canViewLead(Lead $lead): bool
    {
        // Check if lawyer has an active subscription that covers this city
        $subscription = $this->subscription;
        
        if (!$subscription || !$subscription->hasActiveSubscription()) {
            return false;
        }

        return $subscription->canAccessCity($lead->city);
    }

    public function hasPurchasedLead(Lead $lead): bool
    {
        return $this->leadPurchases()
            ->where('lead_id', $lead->id)
            ->where('payment_status', 'completed')
            ->exists();
    }
}
