<?php

namespace App\Filament\Resources\MusicPackages;

use App\Filament\Resources\MusicPackages\Pages\CreateMusicPackage;
use App\Filament\Resources\MusicPackages\Pages\EditMusicPackage;
use App\Filament\Resources\MusicPackages\Pages\ListMusicPackages;
use App\Filament\Resources\MusicPackages\Schemas\MusicPackageForm;
use App\Filament\Resources\MusicPackages\Tables\MusicPackagesTable;
use App\Models\MusicPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MusicPackageResource extends Resource
{
    protected static ?string $model = MusicPackage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MusicPackageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MusicPackagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMusicPackages::route('/'),
            'create' => CreateMusicPackage::route('/create'),
            'edit' => EditMusicPackage::route('/{record}/edit'),
        ];
    }
}
