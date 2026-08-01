<?php

namespace App\Filament\Resources\Leases\Pages;

use App\Exceptions\LeaseException;
use App\Filament\Resources\Leases\LeaseResource;
use App\Services\LeaseService;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CreateLease extends CreateRecord
{
    protected static string $resource = LeaseResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $actor = Filament::auth()->user() ?? auth()->user();

        if (! $actor) {
            throw ValidationException::withMessages([
                'unit_id' => 'You must be signed in to create a lease.',
            ]);
        }

        try {
            return app(LeaseService::class)->createLease($data, $actor);
        } catch (LeaseException $exception) {
            Notification::make()
                ->danger()
                ->title('Could not create lease')
                ->body($exception->getMessage())
                ->send();

            throw ValidationException::withMessages([
                'unit_id' => $exception->getMessage(),
            ]);
        }
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Lease created')
            ->body('The rental agreement has been saved.');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
