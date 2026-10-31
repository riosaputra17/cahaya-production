<?php

namespace App\Filament\Resources\MusicPackages\Pages;

use App\Filament\Resources\MusicPackages\MusicPackageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMusicPackages extends ListRecords
{
    protected static string $resource = MusicPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
