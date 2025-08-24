<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'image',
        'category',
        'keywords',
        'sort_order',
        'is_published',
        'published_at',
        'content',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'keywords' => 'array',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
