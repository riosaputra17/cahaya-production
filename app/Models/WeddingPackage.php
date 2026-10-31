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

    public function items(): HasMany
    {
        return $this->hasMany(WeddingPackageItem::class)->orderBy('order');
    }
}
