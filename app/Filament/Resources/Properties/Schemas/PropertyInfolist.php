<?php

namespace App\Filament\Resources\Properties\Schemas;

use App\Enums\PropertyType;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PropertyInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Property Overview')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->schema([
                        TextEntry::make('property_name')
                            ->label('Property name')
                            ->weight('bold'),

                        TextEntry::make('property_type')
                            ->label('Type')
                            ->badge()
                            ->color('primary')
                            ->formatStateUsing(
                                fn (PropertyType $state): string => $state->label()
                            ),

                        TextEntry::make('status')
                            ->badge(),

                        TextEntry::make('total_units')
                            ->label('Total units')
                            ->numeric(),

                        TextEntry::make('description')
                            ->placeholder('No description provided.')
                            ->columnSpanFull(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Location')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->schema([
                        TextEntry::make('address')
                            ->columnSpanFull(),

                        TextEntry::make('city'),
                        TextEntry::make('state')
                            ->label('State / Province')
                            ->placeholder('—'),
                        TextEntry::make('country'),
                        TextEntry::make('postal_code')
                            ->label('Postal code')
                            ->placeholder('—'),
                        TextEntry::make('latitude')
                            ->placeholder('—'),
                        TextEntry::make('longitude')
                            ->placeholder('—'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Ownership & Audit')
                    ->icon(Heroicon::OutlinedShieldCheck)
                    ->schema([
                        TextEntry::make('landlord.name')
                            ->label('Landlord')
                            ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),

                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime()
                            ->sinceTooltip(),

                        TextEntry::make('updated_at')
                            ->label('Last updated')
                            ->dateTime()
                            ->sinceTooltip(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 3,
                    ]),
            ])
            ->columns(1);
    }
}
