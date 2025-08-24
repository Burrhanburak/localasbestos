<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    
    protected $fillable = [
        'title', 'slug', 'description', 'content', 
        'vimeo_id', 'youtube_id', 'thumbnail_url', 
        'duration', 'category', 'location', 
        'target_keywords', 'meta_title', 'meta_description',
        'is_published'
    ];



    protected $casts = [
        'target_keywords' => 'array',
    ];
}
