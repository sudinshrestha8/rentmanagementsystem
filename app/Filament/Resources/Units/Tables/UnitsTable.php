<?php

namespace App\Filament\Resources\Units\Tables;

use App\Enums\UnitStatus;
use App\Enums\UnitType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UnitsTable
{
    public static function configure(Table $table, bool $includeProperty = true): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordTitleAttribute('unit_number')
            ->columns([
                TextColumn::make('property.property_name')
                    ->label('Property')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->searchable()
                    ->sortable()
                    ->visible($includeProperty),

                TextColumn::make('unit_number')
                    ->label('Unit')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit_type')
                    ->label('Type')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('monthly_rent')
                    ->label('Rent')
                    ->money('NPR')
                    ->sortable(),

                TextColumn::make('bedrooms')
                    ->numeric()
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('bathrooms')
                    ->numeric()
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M j, Y')
                    ->sinceTooltip()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(UnitStatus::options())
                    ->native(false),

                SelectFilter::make('unit_type')
                    ->label('Type')
                    ->options(UnitType::options())
                    ->native(false),

                SelectFilter::make('property_id')
                    ->label('Property')
                    ->relationship(
                        'property',
                        'property_name',
                        modifyQueryUsing: function (Builder $query): Builder {
                            $user = Filament::auth()->user();

                            return $user?->isAdmin()
                                ? $query
                                : $query->where('landlord_id', $user?->getKey());
                        },
                    )
                    ->searchable()
                    ->preload()
                    ->visible($includeProperty),

                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Unit moved to trash'),
                RestoreAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Unit restored'),
                ForceDeleteAction::make()
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->requiresConfirmation(),
                    RestoreBulkAction::make()->requiresConfirmation(),
                    ForceDeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedHomeModern)
            ->emptyStateHeading('No units found')
            ->emptyStateDescription('Create a unit under one of your properties.')
            ->paginated([10, 25, 50, 100])
            ->striped();
    }
}
