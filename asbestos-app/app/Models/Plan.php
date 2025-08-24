<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'stripe_product_id',
        'plan_type',
        'billing_cycle',
        'price',
        'currency',
        'description',
        'features',
        'is_active',
        'sort_order',
        'max_leads_per_month',
        'max_cities',
        'is_featured',
        'discount_percentage',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'stripe_product_id', 'stripe_product_id');
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    public function getDisplayNameAttribute(): string
    {
        $name = $this->name;
        if ($this->billing_cycle === 'yearly') {
            $name .= ' (Yearly)';
        } elseif ($this->billing_cycle === 'monthly') {
            $name .= ' (Monthly)';
        }
        return $name;
    }

    public function getPlanTypeColorAttribute(): string
    {
        return match($this->plan_type) {
            'basic' => '#808080', // Gray
            'starter' => '#3B82F6', // Blue
            'professional' => '#F59E0B', // Amber
            'premium' => '#10B981', // Emerald
            'enterprise' => '#8B5CF6', // Violet
            'small_firm' => '#EF4444', // Red
            'mid_size_firm' => '#F97316', // Orange
            'large_firm' => '#6366F1', // Indigo
            'market_dominator' => '#EC4899', // Pink
            'revenue_maximizer' => '#14B8A6', // Teal
            'addon' => '#6B7280', // Gray
            default => '#6B7280'
        };
    }

    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->features ?? []);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('plan_type', $type);
    }

    public static function seedFromStripeMapping(): void
    {
        $mapping = Subscription::getStripeProductMapping();
        
        foreach ($mapping as $key => $data) {
            static::updateOrCreate(
                ['stripe_product_id' => $data['stripe_product_id']],
                [
                    'name' => static::generatePlanName($data),
                    'plan_type' => $data['plan_type'],
                    'billing_cycle' => $data['billing_cycle'],
                    'price' => $data['price'],
                    'currency' => 'USD',
                    'features' => $data['features'] ?? [],
                    'description' => $data['description'] ?? null,
                    'is_active' => true,
                ]
            );
        }
    }

    private static function generatePlanName(array $data): string
    {
        $baseName = match($data['plan_type']) {
            'basic' => 'Basic (Free)',
            'starter' => 'Starter Plan',
            'professional' => 'Professional Plan',
            'premium' => 'Premium Plan',
            'enterprise' => 'Enterprise Plan',
            'small_firm' => 'Small Firm',
            'mid_size_firm' => 'Mid-Size Firm',
            'large_firm' => 'Large Firm',
            'market_dominator' => 'Market Dominator',
            'revenue_maximizer' => 'Revenue Maximizer',
            'addon' => 'Add-on Service',
            default => ucfirst(str_replace('_', ' ', $data['plan_type']))
        };
        
        if ($data['billing_cycle'] === 'yearly') {
            $baseName .= ' (Yearly)';
        } elseif ($data['billing_cycle'] === 'monthly' && $data['plan_type'] !== 'basic') {
            $baseName .= ' (Monthly)';
        }
        
        return $baseName;
    }
}
