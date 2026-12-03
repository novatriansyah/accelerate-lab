<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'meta_title',
        'slug',
        'icon',
        'short_description',
        'content',
        'sort_order',
        'features',
        'technologies',
        'process',
        'cta_text',
        'category',
        'headline',
        'benefits',
        'hero_image',
        'has_custom_page',
    ];

    protected $casts = [
        'features' => 'array',
        'technologies' => 'array',
        'process' => 'array',
        'benefits' => 'array',
        'has_custom_page' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('global_services'));
        static::deleted(fn () => Cache::forget('global_services'));
    }
}
