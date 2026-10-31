<?php

namespace App\Filament\Resources\WeddingPackages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WeddingPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Paket')
                    ->required(),
                TextInput::make('price_display')
                    ->label('Teks Tampilan Harga (misal: Rp 20 Juta)')
                    ->required(),
                FileUpload::make('bg_image')
                    ->label('Foto Background (Opsional)')
                    ->image()
                    ->disk('public')
                    ->directory('wedding-packages')
                    ->nullable()
                    ->helperText('Kosongkan jika hanya ingin update detail teks/harga tanpa mengubah foto.'),
                TagsInput::make('summary_points')
                    ->label('Poin Ringkasan di Kartu Depan')
                    ->placeholder('Ketik poin lalu tekan Enter'),
                TextInput::make('order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Aktif Ditampilkan')
                    ->default(true),
                Repeater::make('items')
                    ->label('Rincian Lengkap Modal Pop-up')
                    ->relationship('items')
                    ->schema([
                        Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'makeUp' => 'Make Up & Busana',
                                'dekorasi' => 'Dekorasi',
                                'tenda' => 'Tenda & Perlengkapan',
                                'dokumentasi' => 'Dokumentasi',
                            ])
                            ->required(),
                        TextInput::make('item_name')
                            ->label('Rincian Item')
                            ->required(),
                    ])
                    ->orderColumn('order')
                    ->columnSpanFull(),
            ]);
    }
}
