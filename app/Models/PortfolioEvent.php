<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioEvent extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'event_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function ($event) {
            if (empty($event->image)) {
                $event->image = '/img/event_corp.jpg';
            }
        });

        static::updating(function ($event) {
            if (empty($event->image)) {
                $event->image = $event->getOriginal('image') ?: '/img/event_corp.jpg';
            }
        });
    }
}
