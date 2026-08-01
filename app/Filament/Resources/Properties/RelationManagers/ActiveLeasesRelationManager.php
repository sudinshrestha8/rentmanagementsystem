<?php

namespace App\Filament\Resources\Properties\RelationManagers;

use App\Enums\LeaseStatus;
use App\Filament\Resources\Leases\LeaseResource;
use App\Filament\Resources\Leases\Tables\LeasesTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ActiveLeasesRelationManager extends RelationManager
{
    protected static string $relationship = 'leases';

    protected static ?string $title = 'Active Leases';

    public function table(Table $table): Table
    {
        return LeasesTable::configure(
            $table,
            includeProperty: false,
            activeOnly: true,
        )
            ->headerActions([])
            ->recordUrl(fn (Model $record): string => LeaseResource::getUrl('view', ['record' => $record]))
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->where('lease_status', LeaseStatus::Active)
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
