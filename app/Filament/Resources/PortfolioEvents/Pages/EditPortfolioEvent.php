<?php

namespace App\Filament\Resources\PortfolioEvents\Pages;

use App\Filament\Resources\PortfolioEvents\PortfolioEventResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPortfolioEvent extends EditRecord
{
    protected static string $resource = PortfolioEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
