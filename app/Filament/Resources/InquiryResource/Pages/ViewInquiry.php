<?php

namespace App\Filament\Resources\InquiryResource\Pages;

use App\Filament\Resources\InquiryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInquiry extends ViewRecord
{
    protected static string $resource = InquiryResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if (! $this->record->is_read) {
            $this->record->update(['is_read' => true]);
            $this->refreshFormData(['is_read']);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('toggleRead')
                ->label(fn (): string => $this->record->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca')
                ->icon(fn (): string => $this->record->is_read ? 'heroicon-o-envelope' : 'heroicon-o-envelope-open')
                ->color(fn (): string => $this->record->is_read ? 'warning' : 'success')
                ->action(function (): void {
                    $this->record->update(['is_read' => ! $this->record->is_read]);
                    $this->refreshFormData(['is_read']);
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
