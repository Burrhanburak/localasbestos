<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'category',
        'keywords',
        'sort_order',
        'is_published'
    ];

    protected $casts = [
        'keywords' => 'array',
        'is_published' => 'boolean',
        'sort_order' => 'integer'
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
