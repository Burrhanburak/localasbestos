<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'state',
        'city',
        'zip_code',
        'address',
        'country',
        'device',
        'browser',
        'ip_address',
        'guide_type',
        'source',
        'message',
        'diagnosis_year',
        'work_city',
        'exposure_type',
        'current_condition',
        'is_purchased',
        'purchase_count',
        'badge_type',
        'high_intent',
        'urgent_help_requested', // New field for tracking "Acil yardım istiyorum" selection
    ];

    protected $casts = [
        'high_intent' => 'boolean',
        'urgent_help_requested' => 'boolean',
        'is_purchased' => 'boolean',
        'purchase_count' => 'integer',
    ];

    public function stateModel()
    {
        return $this->belongsTo(State::class, 'state', 'name');
    }

    public function cityModel()
    {
        return $this->belongsTo(City::class, 'city', 'name');
    }

    public function getBadgeTypeAttribute()
    {
        return $this->attributes['badge_type'] ?? 'basic';
    }

    public function getPriceMultiplier()
    {
        switch ($this->badge_type) {
            case 'pre_qualified':
                return 1.30; // +30%
            case 'high_intent':
                return 1.50; // +50%
            case 'exclusive':
                return 2.00; // +100%
            default:
                return 1.00; // Basic
        }
    }

    public function getCalculatedPrice()
    {
        // Use Stripe product pricing based on badge type
        $leadProducts = Subscription::getLeadProductMapping();
        
        return match($this->badge_type) {
            'basic' => $leadProducts['basic_lead']['price'] ?? 1200.00,
            'pre_qualified' => $leadProducts['qualified_lead']['price'] ?? 2400.00,
            'high_intent' => $leadProducts['high_intent_lead']['price'] ?? 3800.00,
            'exclusive' => $leadProducts['exclusive_lead']['price'] ?? 6500.00,
            default => $leadProducts['basic_lead']['price'] ?? 1200.00,
        };
    }

    public function getStripeProductId()
    {
        $leadProducts = Subscription::getLeadProductMapping();
        
        return match($this->badge_type) {
            'basic' => $leadProducts['basic_lead']['stripe_product_id'],
            'pre_qualified' => $leadProducts['qualified_lead']['stripe_product_id'],
            'high_intent' => $leadProducts['high_intent_lead']['stripe_product_id'],
            'exclusive' => $leadProducts['exclusive_lead']['stripe_product_id'],
            default => $leadProducts['basic_lead']['stripe_product_id'],
        };
    }

    public function getBadgeLabel()
    {
        switch ($this->badge_type) {
            case 'pre_qualified':
                return '🟡 Pre-qualified';
            case 'high_intent':
                return '🔴 High-Intent';
            case 'exclusive':
                return '🟢 Exclusive';
            default:
                return '⚪ Basic';
        }
    }

    public function getBadgeDescription()
    {
        switch ($this->badge_type) {
            case 'pre_qualified':
                return 'Pre-screened, information verified';
            case 'high_intent':
                return 'Urgent help requested by client';
            case 'exclusive':
                return 'Sold exclusively to one attorney';
            default:
                return 'Standard lead submission';
        }
    }

    public function getBadgeEmoji()
    {
        switch ($this->badge_type) {
            case 'pre_qualified':
                return '🟡';
            case 'high_intent':
                return '🔴';
            case 'exclusive':
                return '🟢';
            default:
                return '⚪';
        }
    }

    public function getBadgeColor()
    {
        switch ($this->badge_type) {
            case 'pre_qualified':
                return '#FFA500'; // Orange
            case 'high_intent':
                return '#FF0000'; // Red
            case 'exclusive':
                return '#00FF00'; // Green
            default:
                return '#808080'; // Gray
        }
    }

    public function getPricingStrategy()
    {
        switch ($this->badge_type) {
            case 'pre_qualified':
                return '+30% price';
            case 'high_intent':
                return '+50% price';
            case 'exclusive':
                return '+100% price';
            default:
                return 'Standard price';
        }
    }

    /**
     * Check if lead should be automatically marked as high intent
     * based on form content and user selections
     */
    public function shouldAutoMarkAsHighIntent()
    {
        $highIntentKeywords = ['urgent', 'acil', 'emergency', 'dying', 'terminal', 'critical', 'severe', 'help me', 'yardım'];
        $message = strtolower($this->message ?? '');
        
        foreach ($highIntentKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }
        
        // Check for high-intent guide types
        if (in_array($this->guide_type, ['mesothelioma', 'compensation'])) {
            return true;
        }
        
        return false;
    }
}
