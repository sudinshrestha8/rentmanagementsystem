<?php

namespace App\Filament\Resources\Units\RelationManagers;

use App\Filament\Resources\Leases\LeaseResource;
use App\Filament\Resources\Leases\Tables\LeasesTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LeasesRelationManager extends RelationManager
{
    protected static string $relationship = 'leases';

    protected static ?string $title = 'Lease History';

    public function table(Table $table): Table
    {
        return LeasesTable::configure(
            $table,
            includeProperty: false,
            includeUnit: false,
        )
            ->headerActions([])
            ->recordUrl(fn (Model $record): string => LeaseResource::getUrl('view', ['record' => $record]))
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
