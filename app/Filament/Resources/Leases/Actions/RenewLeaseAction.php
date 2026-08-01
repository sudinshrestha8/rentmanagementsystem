<?php

namespace App\Filament\Resources\Leases\Actions;

use App\Enums\LeaseStatus;
use App\Filament\Resources\Leases\LeaseResource;
use App\Models\Lease;
use App\Services\LeaseService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;

class RenewLeaseAction
{
    public static function make(): Action
    {
        return Action::make('renew')
            ->label('Renew')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('success')
            ->visible(fn (Lease $record): bool => in_array(
                $record->lease_status,
                [LeaseStatus::Active, LeaseStatus::Expired],
                true,
            ))
            ->authorize(fn (Lease $record): bool => Filament::auth()->user()?->can('renew', $record) ?? false)
            ->requiresConfirmation()
            ->modalHeading('Renew lease')
            ->modalDescription('A new lease will be created and linked to this one. The current lease is kept for history.')
            ->form([
                DatePicker::make('end_date')
                    ->label('New end date')
                    ->required()
                    ->native(false)
                    ->default(fn (Lease $record): string => Carbon::parse($record->end_date)->addYear()->toDateString())
                    ->after(fn (Lease $record): string => Carbon::parse($record->end_date)->toDateString()),
                TextInput::make('monthly_rent')
                    ->label('Monthly rent')
                    ->numeric()
                    ->prefix('NPR')
                    ->required()
                    ->rule('gt:0')
                    ->default(fn (Lease $record): mixed => $record->monthly_rent),
                TextInput::make('security_deposit')
                    ->label('Security deposit')
                    ->numeric()
                    ->prefix('NPR')
                    ->minValue(0)
                    ->default(fn (Lease $record): mixed => $record->security_deposit),
            ])
            ->action(function (Lease $record, array $data, LeaseService $service): void {
                $renewal = $service->renewLease($record, $data, Filament::auth()->user());

                Notification::make()
                    ->success()
                    ->title('Lease renewed')
                    ->body("Created {$renewal->lease_number} from {$record->lease_number}.")
                    ->send();

                redirect(LeaseResource::getUrl('edit', ['record' => $renewal]));
            });
    }
}
