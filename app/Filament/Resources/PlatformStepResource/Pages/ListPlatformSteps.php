<?php

namespace App\Filament\Resources\PlatformStepResource\Pages;

use App\Filament\Resources\PlatformStepResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlatformSteps extends ListRecords
{
    protected static string $resource = PlatformStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
