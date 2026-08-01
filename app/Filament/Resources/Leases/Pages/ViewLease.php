<?php

namespace App\Filament\Resources\Leases\Pages;

use App\Filament\Resources\Leases\Actions\DownloadContractAction;
use App\Filament\Resources\Leases\Actions\DuplicateLeaseAction;
use App\Filament\Resources\Leases\Actions\RenewLeaseAction;
use App\Filament\Resources\Leases\Actions\TerminateLeaseAction;
use App\Filament\Resources\Leases\LeaseResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLease extends ViewRecord
{
    protected static string $resource = LeaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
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
}
