<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('admin_whatsapp_number')
                    ->required()
                    ->default('6281234567890'),
                Textarea::make('default_whatsapp_message')
                    ->columnSpanFull(),
                TextInput::make('instagram_url')
                    ->url(),
                TextInput::make('tiktok_url')
                    ->url(),
                TextInput::make('youtube_url')
                    ->url(),
                TextInput::make('facebook_url')
                    ->url(),
                TextInput::make('basecamp_location')
                    ->required()
                    ->default('Bekasi - Cikarang, Jawa Barat'),
                TextInput::make('operational_hours')
                    ->required()
                    ->default('Setiap Hari: 08.00 - 22.00 WIB'),
                TextInput::make('specialization_text')
                    ->required()
                    ->default('Music, Sound, Wedding & Event Organizer'),
            ]);
    }
}
