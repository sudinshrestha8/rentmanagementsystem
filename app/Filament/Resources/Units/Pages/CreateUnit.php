<?php

namespace App\Filament\Resources\Units\Pages;

use App\Filament\Resources\Properties\PropertyResource;
use App\Filament\Resources\Units\UnitResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateUnit extends CreateRecord
{
    protected static string $resource = UnitResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $property = PropertyResource::getEloquentQuery()
            ->findOrFail($data['property_id'] ?? null);

        $data['property_id'] = $property->getKey();

        return $data;
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Unit created')
            ->body('The unit is ready to manage.');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
