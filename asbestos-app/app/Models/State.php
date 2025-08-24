<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'abbreviation',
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

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'state', 'name');
    }
}
