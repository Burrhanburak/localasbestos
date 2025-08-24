<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'content',
        'products_made',
        'status',
        'settlement_amount',
        'lawsuit_history',
        'founded_year',
        'headquarters',
        'is_published'
    ];

    protected $casts = [
        'products_made' => 'array',
        'lawsuit_history' => 'array',
        'settlement_amount' => 'decimal:2',
        'is_published' => 'boolean'
    ];

    public function asbestosProducts()
    {
        return $this->belongsToMany(AsbestosProduct::class, 'company_asbestos_product');
    }
}
