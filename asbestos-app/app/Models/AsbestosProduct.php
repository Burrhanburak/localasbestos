<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsbestosProduct extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'content',
        'industries_used',
        'health_risks',
        'banned_date',
        'alternatives',
        'featured_image',
        'is_published'
    ];

    protected $casts = [
        'industries_used' => 'array',
        'health_risks' => 'array',
        'alternatives' => 'array',
        'is_published' => 'boolean'
    ];

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_asbestos_product');
    }

    public function healthConditions()
    {
        return $this->belongsToMany(HealthCondition::class, 'asbestos_product_health_condition');
    }
}
