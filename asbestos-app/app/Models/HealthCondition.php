<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthCondition extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'content',
        'meta_title',
        'meta_description',
        'symptoms',
        'causes',
        'treatment_options',
        'featured_image',
        'is_published'
    ];

    protected $casts = [
        'symptoms' => 'array',
        'causes' => 'array',
        'treatment_options' => 'array',
        'is_published' => 'boolean'
    ];

    public function asbestosProducts()
    {
        return $this->belongsToMany(AsbestosProduct::class, 'asbestos_product_health_condition');
    }
}
