<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'state_id',
        'content',
        'meta_title',
        'meta_description',
        'exposure_sites',
        'is_published'
    ];

    protected $casts = [
        'exposure_sites' => 'array',
        'is_published' => 'boolean'
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'city', 'name');
    }
}
