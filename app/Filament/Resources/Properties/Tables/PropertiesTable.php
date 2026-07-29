<?php

namespace App\Filament\Resources\Properties\Tables;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PropertiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordTitleAttribute('property_name')
            ->columns([
                TextColumn::make('property_name')
                    ->label('Property')
                    ->description(fn ($record): string => $record->address)
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->weight('semibold')
                    ->searchable(['property_name', 'address'])
                    ->sortable()
                    ->wrap(),

                TextColumn::make('property_type')
                    ->label('Type')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(
                        fn (PropertyType $state): string => $state->label()
                    )
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('city')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('country')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('total_units')
                    ->label('Units')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('landlord.name')
                    ->label('Landlord')
                    ->searchable()
                    ->sortable()
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->sinceTooltip()
                    ->toggleable(),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('M j, Y')
                    ->sortable()
                    ->sinceTooltip()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(PropertyStatus::options())
                    ->native(false),

                SelectFilter::make('property_type')
                    ->label('Property type')
                    ->options(PropertyType::options())
                    ->native(false),

                Filter::make('created_at')
                    ->label('Created date')
                    ->schema([
                        DatePicker::make('created_from')
                            ->label('Created from')
                            ->native(false),
                        DatePicker::make('created_until')
                            ->label('Created until')
                            ->native(false),
                    ])
                    ->columns(2)
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when(
                            $data['created_from'] ?? null,
                            fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date),
                        )
                        ->when(
                            $data['created_until'] ?? null,
                            fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date),
                        )),

                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Property moved to trash'),
                RestoreAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Property restored'),
                ForceDeleteAction::make()
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                    ->requiresConfirmation()
                    ->successNotificationTitle('Property permanently deleted'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->requiresConfirmation(),
                    RestoreBulkAction::make()
                        ->requiresConfirmation(),
                    ForceDeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedBuildingOffice2)
            ->emptyStateHeading('No properties yet')
            ->emptyStateDescription('Create your first property to start managing your rental portfolio.')
            ->paginated([10, 25, 50, 100])
            ->striped();
    }
}
