<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function ($slide) {
            if (empty($slide->bg_image)) {
                $slide->bg_image = '/img/slide.webp';
            }
        });

        static::updating(function ($slide) {
            if (empty($slide->bg_image)) {
                $slide->bg_image = $slide->getOriginal('bg_image') ?: '/img/slide.webp';
            }
        });
    }
}
