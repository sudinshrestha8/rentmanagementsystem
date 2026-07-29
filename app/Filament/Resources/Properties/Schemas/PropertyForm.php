<?php

namespace App\Filament\Resources\Properties\Schemas;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->description('Core information used to identify this property.')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->schema([
                        TextInput::make('property_name')
                            ->label('Property name')
                            ->placeholder('e.g. Himalaya Apartments')
                            ->helperText('Use a clear name that is easy to recognize.')
                            ->prefixIcon(Heroicon::OutlinedBuildingOffice)
                            ->required()
                            ->maxLength(100)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeString(...))
                            ->columnSpanFull(),

                        Select::make('property_type')
                            ->label('Property type')
                            ->options(PropertyType::options())
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->required()
                            ->prefixIcon(Heroicon::OutlinedHomeModern)
                            ->helperText('Select the category that best describes the property.'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Property Details')
                    ->description('Optional context and the number of rentable units.')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->schema([
                        Textarea::make('description')
                            ->placeholder('Add helpful notes about amenities, access, or usage…')
                            ->helperText('Maximum 1,000 characters.')
                            ->rows(5)
                            ->maxLength(1000)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...))
                            ->columnSpanFull(),

                        TextInput::make('total_units')
                            ->label('Total units')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(10000)
                            ->default(0)
                            ->required()
                            ->prefixIcon(Heroicon::OutlinedSquares2x2)
                            ->helperText('Enter 0 if units have not been configured yet.'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Location')
                    ->description('Postal address and optional map coordinates.')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->schema([
                        TextInput::make('address')
                            ->placeholder('Street address')
                            ->prefixIcon(Heroicon::OutlinedMapPin)
                            ->required()
                            ->maxLength(255)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeString(...))
                            ->columnSpanFull(),

                        TextInput::make('city')
                            ->placeholder('Kathmandu')
                            ->required()
                            ->maxLength(120)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeString(...)),

                        TextInput::make('state')
                            ->label('State / Province')
                            ->placeholder('Bagmati Pradesh')
                            ->maxLength(120)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...)),

                        TextInput::make('country')
                            ->placeholder('Nepal')
                            ->default('Nepal')
                            ->required()
                            ->maxLength(120)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeString(...)),

                        TextInput::make('postal_code')
                            ->label('Postal code')
                            ->placeholder('44600')
                            ->maxLength(20)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...)),

                        TextInput::make('latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->step('0.00000001')
                            ->placeholder('27.71720000')
                            ->helperText('Optional. Valid range: −90 to 90.'),

                        TextInput::make('longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->step('0.00000001')
                            ->placeholder('85.32400000')
                            ->helperText('Optional. Valid range: −180 to 180.'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Settings')
                    ->description('Control whether this property is active in RentFlow.')
                    ->icon(Heroicon::OutlinedCog6Tooth)
                    ->schema([
                        Select::make('status')
                            ->options(PropertyStatus::options())
                            ->native(false)
                            ->required()
                            ->default(PropertyStatus::Active->value)
                            ->prefixIcon(Heroicon::OutlinedSignal)
                            ->helperText('Inactive properties remain available for reporting.'),
                    ]),
            ])
            ->columns(1);
    }

    private static function sanitizeString(mixed $state): string
    {
        return trim(strip_tags((string) $state));
    }

    private static function sanitizeNullableString(mixed $state): ?string
    {
        $value = self::sanitizeString($state);

        return $value === '' ? null : $value;
    }
}
