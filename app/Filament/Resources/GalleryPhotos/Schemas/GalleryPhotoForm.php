<?php

namespace App\Filament\Resources\GalleryPhotos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryPhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('category')
                    ->required(),
                FileUpload::make('image_path')
                    ->label('Foto Galeri (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('gallery-photos')
                    ->nullable()
                    ->helperText('Kosongkan jika hanya ingin update judul/kategori tanpa mengganti foto.'),
                TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
