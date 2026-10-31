<?php

namespace App\Filament\Resources\PortfolioEvents\Pages;

use App\Filament\Resources\PortfolioEvents\PortfolioEventResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePortfolioEvent extends CreateRecord
{
    protected static string $resource = PortfolioEventResource::class;
}
