<?php

namespace App\Filament\Resources\Leases\Actions;

use App\Enums\LeaseStatus;
use App\Models\Lease;
use App\Services\LeaseService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;

class TerminateLeaseAction
{
    public static function make(): Action
    {
        return Action::make('terminate')
            ->label('Terminate')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->visible(fn (Lease $record): bool => in_array(
                $record->lease_status,
                [LeaseStatus::Active, LeaseStatus::Pending],
                true,
            ))
            ->authorize(fn (Lease $record): bool => Filament::auth()->user()?->can('terminate', $record) ?? false)
            ->requiresConfirmation()
            ->modalHeading('Terminate lease')
            ->modalDescription('The unit will be marked vacant and future payment generation will stop.')
            ->form([
                DatePicker::make('termination_date')
                    ->label('Termination date')
                    ->required()
                    ->native(false)
                    ->default(now()->toDateString()),
                Textarea::make('reason')
                    ->label('Termination reason')
                    ->required()
                    ->rows(3)
                    ->maxLength(1000),
            ])
            ->action(function (Lease $record, array $data, LeaseService $service): void {
                $service->terminateLease(
                    $record,
                    Carbon::parse($data['termination_date']),
                    $data['reason'] ?? null,
                    Filament::auth()->user(),
                );

                Notification::make()
                    ->success()
                    ->title('Lease terminated')
                    ->body("{$record->lease_number} has been terminated and the unit is vacant.")
                    ->send();
            });
    }
}
