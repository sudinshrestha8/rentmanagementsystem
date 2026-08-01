<?php

namespace App\Filament\Resources\Leases\Tables;

use App\Enums\LeaseStatus;
use App\Filament\Resources\Leases\Actions\DownloadContractAction;
use App\Filament\Resources\Leases\Actions\DuplicateLeaseAction;
use App\Filament\Resources\Leases\Actions\RenewLeaseAction;
use App\Filament\Resources\Leases\Actions\TerminateLeaseAction;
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

class LeasesTable
{
    public static function configure(
        Table $table,
        bool $includeProperty = true,
        bool $includeTenant = true,
        bool $includeUnit = true,
        bool $activeOnly = false,
    ): Table {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordTitleAttribute('lease_number')
            ->columns([
                TextColumn::make('lease_number')
                    ->label('Lease')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('tenant.full_name')
                    ->label('Tenant')
                    ->searchable(['first_name', 'last_name', 'email', 'phone'])
                    ->sortable(['first_name', 'last_name'])
                    ->visible($includeTenant),

                TextColumn::make('property.property_name')
                    ->label('Property')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->searchable()
                    ->sortable()
                    ->visible($includeProperty),

                TextColumn::make('unit.unit_number')
                    ->label('Unit')
                    ->searchable()
                    ->sortable()
                    ->visible($includeUnit),

                TextColumn::make('monthly_rent')
                    ->label('Rent')
                    ->money('NPR')
                    ->sortable(),

                TextColumn::make('start_date')
                    ->label('Start')
                    ->date('M j, Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('End')
                    ->date('M j, Y')
                    ->sortable(),

                TextColumn::make('lease_status')
                    ->label('Status')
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
                SelectFilter::make('lease_status')
                    ->label('Status')
                    ->options(LeaseStatus::options())
                    ->native(false)
                    ->visible(! $activeOnly),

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

                SelectFilter::make('tenant_id')
                    ->label('Tenant')
                    ->relationship(
                        'tenant',
                        'first_name',
                        modifyQueryUsing: function (Builder $query): Builder {
                            $user = Filament::auth()->user();

                            return $user?->isAdmin()
                                ? $query
                                : $query->where('landlord_id', $user?->getKey());
                        },
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn ($record): string => trim($record->full_name),
                    )
                    ->searchable(['first_name', 'last_name', 'email', 'phone'])
                    ->preload()
                    ->visible($includeTenant),

                SelectFilter::make('active')
                    ->label('Active')
                    ->options(['1' => 'Active only'])
                    ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                        ? $query->where('lease_status', LeaseStatus::Active)
                        : $query)
                    ->visible(! $activeOnly),

                SelectFilter::make('expired')
                    ->label('Expired')
                    ->options(['1' => 'Expired only'])
                    ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                        ? $query->where('lease_status', LeaseStatus::Expired)
                        : $query)
                    ->visible(! $activeOnly),

                SelectFilter::make('terminated')
                    ->label('Terminated')
                    ->options(['1' => 'Terminated only'])
                    ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                        ? $query->where('lease_status', LeaseStatus::Terminated)
                        : $query)
                    ->visible(! $activeOnly),

                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                RenewLeaseAction::make(),
                TerminateLeaseAction::make(),
                DownloadContractAction::make(),
                DuplicateLeaseAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Lease moved to trash'),
                RestoreAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Lease restored'),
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
            ->emptyStateIcon(Heroicon::OutlinedDocumentText)
            ->emptyStateHeading('No leases found')
            ->emptyStateDescription('Create a lease to connect a tenant with a vacant unit.')
            ->paginated([10, 25, 50, 100])
            ->striped();
    }
}
