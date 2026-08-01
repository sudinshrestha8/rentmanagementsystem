<?php

namespace App\Filament\Resources\Leases\Actions;

use App\Enums\UnitStatus;
use App\Exceptions\LeaseException;
use App\Filament\Resources\Leases\LeaseResource;
use App\Models\Lease;
use App\Services\LeaseService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

class DuplicateLeaseAction
{
    public static function make(): Action
    {
        return Action::make('duplicate')
            ->label('Duplicate')
            ->icon(Heroicon::OutlinedDocumentDuplicate)
            ->color('gray')
            ->visible(fn (Lease $record): bool => $record->unit?->status === UnitStatus::Vacant)
            ->authorize(fn (Lease $record): bool => Filament::auth()->user()?->can('create', Lease::class) ?? false)
            ->requiresConfirmation()
            ->modalHeading('Duplicate lease')
            ->modalDescription('Creates a new draft lease with the same terms on the same vacant unit.')
            ->action(function (Lease $record, LeaseService $service): void {
                try {
                    $duplicate = $service->duplicateLease($record, Filament::auth()->user());
                } catch (LeaseException $exception) {
                    Notification::make()
                        ->danger()
                        ->title('Could not duplicate lease')
                        ->body($exception->getMessage())
                        ->send();

                    return;
                }

                Notification::make()
                    ->success()
                    ->title('Lease duplicated')
                    ->body("Created draft {$duplicate->lease_number}.")
                    ->send();

                redirect(LeaseResource::getUrl('edit', ['record' => $duplicate]));
            });
    }
}
