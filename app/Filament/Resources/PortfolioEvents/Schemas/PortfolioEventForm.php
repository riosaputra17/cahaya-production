<?php

namespace App\Filament\Resources\PortfolioEvents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PortfolioEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('category')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('Sukses Terlaksana'),
                TextInput::make('location')
                    ->required(),
                FileUpload::make('image')
                    ->label('Foto Event (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('portfolio-events')
                    ->nullable()
                    ->helperText('Kosongkan jika hanya ingin update judul/lokasi/status tanpa mengganti foto.'),
                DatePicker::make('event_date'),
                TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
