<?php

namespace App\Filament\Resources\CompanyPillarResource\Pages;

use App\Filament\Resources\CompanyPillarResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanyPillar extends EditRecord
{
    protected static string $resource = CompanyPillarResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['title'] = $this->record->getTranslations('title');
        $data['description'] = $this->record->getTranslations('description');

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
