<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MusicPackage extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function ($pkg) {
            if (empty($pkg->bg_image)) {
                $pkg->bg_image = '/img/product/PriceList3.webp';
            }
        });

        static::updating(function ($pkg) {
            if (empty($pkg->bg_image)) {
                $pkg->bg_image = $pkg->getOriginal('bg_image') ?: '/img/product/PriceList3.webp';
            }
        });
    }

    public function features(): HasMany
    {
        return $this->hasMany(MusicPackageFeature::class)->orderBy('order');
    }
}
