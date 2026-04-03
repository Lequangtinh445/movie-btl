<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $collection = 'movies';

    protected $fillable = [
        'ophim_id',
        'name',
        'slug',
        'origin_name',
        'thumb_url',
        'poster_url',
        'year',
        'is_featured',
        'content',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'year' => 'integer',
    ];
}
