<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function ($photo) {
            if (empty($photo->image_path)) {
                $photo->image_path = '/img/product/PriceList3.webp';
            }
        });

        static::updating(function ($photo) {
            if (empty($photo->image_path)) {
                $photo->image_path = $photo->getOriginal('image_path') ?: '/img/product/PriceList3.webp';
            }
        });
    }
}
