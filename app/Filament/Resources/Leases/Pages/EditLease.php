<?php

namespace App\Filament\Resources\Leases\Pages;

use App\Exceptions\LeaseException;
use App\Filament\Resources\Leases\Actions\DownloadContractAction;
use App\Filament\Resources\Leases\Actions\DuplicateLeaseAction;
use App\Filament\Resources\Leases\Actions\RenewLeaseAction;
use App\Filament\Resources\Leases\Actions\TerminateLeaseAction;
use App\Filament\Resources\Leases\LeaseResource;
use App\Services\LeaseService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class EditLease extends EditRecord
{
    protected static string $resource = LeaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            RenewLeaseAction::make(),
            TerminateLeaseAction::make(),
            DownloadContractAction::make(),
            DuplicateLeaseAction::make(),
            DeleteAction::make()->requiresConfirmation(),
            RestoreAction::make()->requiresConfirmation(),
            ForceDeleteAction::make()
                ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                ->requiresConfirmation(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $actor = Filament::auth()->user() ?? auth()->user();

        if (! $actor) {
            throw ValidationException::withMessages([
                'unit_id' => 'You must be signed in to update a lease.',
            ]);
        }

        try {
            return app(LeaseService::class)->updateLease($record, $data, $actor);
        } catch (LeaseException $exception) {
            Notification::make()
                ->danger()
                ->title('Could not update lease')
                ->body($exception->getMessage())
                ->send();

            throw ValidationException::withMessages([
                'unit_id' => $exception->getMessage(),
            ]);
        }
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Lease updated');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
