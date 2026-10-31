<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('button1_text')
                    ->required()
                    ->default('Layanan Musik'),
                TextInput::make('button1_link')
                    ->required()
                    ->default('#music'),
                TextInput::make('button2_text')
                    ->required()
                    ->default('Portofolio Event'),
                TextInput::make('button2_link')
                    ->required()
                    ->default('#event'),
                FileUpload::make('bg_image')
                    ->image()
                    ->required(),
                FileUpload::make('thumbnail_image')
                    ->image(),
                TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
