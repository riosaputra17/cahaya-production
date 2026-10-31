<?php

namespace App\Filament\Resources\MusicPackages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MusicPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Paket')
                    ->required(),
                TextInput::make('tier')
                    ->label('Kategori / Tier (misal: Grand Concert)'),
                TextInput::make('scale')
                    ->label('Skala Acara (misal: Skala Akbar)'),
                TextInput::make('price')
                    ->label('Harga Angka (Nominal)')
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp'),
                TextInput::make('price_display')
                    ->label('Teks Tampilan Harga (misal: Rp 30 Juta)')
                    ->required(),
                FileUpload::make('bg_image')
                    ->label('Foto Background (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('music-packages')
                    ->nullable()
                    ->helperText('Kosongkan jika hanya ingin update detail teks/harga tanpa mengubah foto.'),
                Toggle::make('is_popular')
                    ->label('Best Seller (Populer)'),
                TextInput::make('order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Aktif Ditampilkan')
                    ->default(true),
                Repeater::make('features')
                    ->label('Daftar Fitur / Spesifikasi')
                    ->relationship('features')
                    ->schema([
                        TextInput::make('feature_name')
                            ->label('Nama Fitur')
                            ->required(),
                    ])
                    ->orderColumn('order')
                    ->columnSpanFull(),
            ]);
    }
}
