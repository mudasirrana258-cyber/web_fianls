<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id', 
        'title', 
        'category', 
        'poster_url', 
        'description', 
        'year', 
        'rating', 
        'actors',
        'is_favorite',
        'watch_later',
        'share_count'
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'is_favorite' => 'boolean',
        'watch_later' => 'boolean',
        'share_count' => 'integer'
    ];
}