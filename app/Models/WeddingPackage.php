<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeddingPackage extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'summary_points' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function ($pkg) {
            if (empty($pkg->bg_image)) {
                $pkg->bg_image = '/img/product/PriceList_wd2.webp';
            }
        });

        static::updating(function ($pkg) {
            if (empty($pkg->bg_image)) {
                $pkg->bg_image = $pkg->getOriginal('bg_image') ?: '/img/product/PriceList_wd2.webp';
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(WeddingPackageItem::class)->orderBy('order');
    }
}
