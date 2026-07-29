<?php

namespace App\Filament\Resources\Tenants\Tables;

use App\Enums\TenantStatus;
use App\Filament\Resources\Tenants\TenantResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TenantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordTitleAttribute('first_name')
            ->columns([
                ImageColumn::make('profile_photo')
                    ->label('')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('first_name')
                    ->label('Name')
                    ->formatStateUsing(fn ($record): string => $record->full_name)
                    ->weight('semibold')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query
                        ->orderBy('last_name', $direction)
                        ->orderBy('first_name', $direction)),

                TextColumn::make('phone')
                    ->icon(Heroicon::OutlinedPhone)
                    ->searchable()
                    ->copyable(),

                TextColumn::make('email')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('occupation')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('landlord.name')
                    ->label('Landlord')
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M j, Y')
                    ->sinceTooltip()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(TenantStatus::options())
                    ->native(false),

                SelectFilter::make('occupation')
                    ->options(fn (): array => TenantResource::getEloquentQuery()
                        ->whereNotNull('occupation')
                        ->where('occupation', '!=', '')
                        ->distinct()
                        ->orderBy('occupation')
                        ->pluck('occupation', 'occupation')
                        ->all())
                    ->searchable()
                    ->native(false),

                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Tenant moved to trash'),
                RestoreAction::make()
                    ->requiresConfirmation()
                    ->successNotificationTitle('Tenant restored'),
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
            ->emptyStateIcon(Heroicon::OutlinedUserGroup)
            ->emptyStateHeading('No tenants found')
            ->emptyStateDescription('Add a tenant record without assigning a unit or lease.')
            ->paginated([10, 25, 50, 100])
            ->striped();
    }
}
