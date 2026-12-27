<?php

namespace App\Filament\Resources\PlatformStepResource\Pages;

use App\Filament\Resources\PlatformStepResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlatformStep extends EditRecord
{
    protected static string $resource = PlatformStepResource::class;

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
