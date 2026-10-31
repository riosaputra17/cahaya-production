<?php

namespace App\Filament\Resources\MusicPackages\Pages;

use App\Filament\Resources\MusicPackages\MusicPackageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMusicPackage extends EditRecord
{
    protected static string $resource = MusicPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
