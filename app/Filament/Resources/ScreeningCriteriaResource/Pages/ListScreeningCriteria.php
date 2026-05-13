<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScreeningCriteriaResource\Pages;

use App\Filament\Resources\ScreeningCriteriaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScreeningCriteria extends ListRecords
{
    protected static string $resource = ScreeningCriteriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
