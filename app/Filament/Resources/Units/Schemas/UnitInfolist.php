<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class UnitInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Unit Overview')
                    ->icon(Heroicon::OutlinedHomeModern)
                    ->schema([
                        TextEntry::make('property.property_name')
                            ->label('Property'),
                        TextEntry::make('unit_number')
                            ->label('Unit number')
                            ->weight('bold'),
                        TextEntry::make('unit_type')
                            ->label('Type')
                            ->badge()
                            ->color('primary'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('floor_number')
                            ->label('Floor')
                            ->placeholder('—'),
                        TextEntry::make('bedrooms')
                            ->placeholder('—'),
                        TextEntry::make('bathrooms')
                            ->placeholder('—'),
                        TextEntry::make('area_sqft')
                            ->label('Area')
                            ->suffix(' sq. ft.')
                            ->placeholder('—'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Pricing & Notes')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->schema([
                        TextEntry::make('monthly_rent')
                            ->label('Monthly rent')
                            ->money('NPR'),
                        TextEntry::make('security_deposit')
                            ->label('Security deposit')
                            ->money('NPR')
                            ->placeholder('—'),
                        TextEntry::make('description')
                            ->placeholder('No description provided.')
                            ->columnSpanFull(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),
            ])
            ->columns(1);
    }
}
