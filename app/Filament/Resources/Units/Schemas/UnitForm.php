<?php

namespace App\Filament\Resources\Units\Schemas;

use App\Enums\UnitStatus;
use App\Enums\UnitType;
use App\Models\Unit;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;

class UnitForm
{
    public static function configure(Schema $schema, bool $includeProperty = true): Schema
    {
        return $schema
            ->components([
                Section::make('General')
                    ->icon(Heroicon::OutlinedHomeModern)
                    ->schema([
                        TextInput::make('unit_number')
                            ->label('Unit number')
                            ->placeholder('e.g. A-101')
                            ->helperText('Must be unique within the selected property.')
                            ->required()
                            ->maxLength(100)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...))
                            ->unique(
                                table: Unit::class,
                                column: 'unit_number',
                                ignoreRecord: true,
                                modifyRuleUsing: function (
                                    Unique $rule,
                                    Get $get,
                                    mixed $livewire,
                                ): Unique {
                                    $propertyId = $get('property_id');

                                    if (! $propertyId && $livewire instanceof RelationManager) {
                                        $propertyId = $livewire->getOwnerRecord()->getKey();
                                    }

                                    return $rule->where('property_id', $propertyId);
                                },
                            ),

                        Select::make('unit_type')
                            ->label('Type')
                            ->options(UnitType::options())
                            ->native(false)
                            ->searchable()
                            ->required()
                            ->default(UnitType::Room->value),

                        Select::make('status')
                            ->options(UnitStatus::options())
                            ->native(false)
                            ->required()
                            ->default(UnitStatus::Vacant->value),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 3,
                    ]),

                Section::make('Property')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->visible($includeProperty)
                    ->schema([
                        Select::make('property_id')
                            ->label('Property')
                            ->relationship(
                                name: 'property',
                                titleAttribute: 'property_name',
                                modifyQueryUsing: function (Builder $query): Builder {
                                    $user = Filament::auth()->user();

                                    return $user?->isAdmin()
                                        ? $query
                                        : $query->where('landlord_id', $user?->getKey());
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Only properties you are authorized to manage are available.'),
                    ]),

                Section::make('Pricing')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->schema([
                        TextInput::make('monthly_rent')
                            ->label('Monthly rent')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('NPR')
                            ->required(),

                        TextInput::make('security_deposit')
                            ->label('Security deposit')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('NPR')
                            ->helperText('Optional refundable deposit.'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Details')
                    ->icon(Heroicon::OutlinedSquares2x2)
                    ->schema([
                        TextInput::make('floor_number')
                            ->label('Floor number')
                            ->numeric()
                            ->integer()
                            ->minValue(-20)
                            ->maxValue(300)
                            ->helperText('Negative values may be used for basement levels.'),

                        TextInput::make('bedrooms')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100),

                        TextInput::make('bathrooms')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100),

                        TextInput::make('area_sqft')
                            ->label('Area (sq. ft.)')
                            ->numeric()
                            ->minValue(0),

                        Textarea::make('description')
                            ->placeholder('Add notes about layout, amenities, or access…')
                            ->maxLength(1000)
                            ->rows(4)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...))
                            ->columnSpanFull(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),
            ])
            ->columns(1);
    }

    private static function sanitizeNullableString(mixed $state): ?string
    {
        $value = trim(strip_tags((string) $state));

        return $value === '' ? null : $value;
    }
}
