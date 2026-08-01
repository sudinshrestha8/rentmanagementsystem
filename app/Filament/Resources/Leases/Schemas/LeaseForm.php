<?php

namespace App\Filament\Resources\Leases\Schemas;

use App\Enums\LateFeeType;
use App\Enums\LeaseStatus;
use App\Enums\RenewalType;
use App\Enums\UnitStatus;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class LeaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Property Information')
                    ->description('Choose the property, then an available unit.')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->schema([
                        Select::make('property_id')
                            ->label('Property')
                            ->options(fn (): array => self::propertyOptions())
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('unit_id', null))
                            ->helperText('Only properties you manage are listed.')
                            ->dehydrated(false),

                        Select::make('unit_id')
                            ->label('Unit')
                            ->options(self::availableUnitOptions(...))
                            ->searchable()
                            ->required()
                            ->live()
                            ->disabled(fn (Get $get): bool => blank($get('property_id')))
                            ->afterStateUpdated(function (mixed $state, Set $set): void {
                                $unit = Unit::query()->find($state);

                                if ($unit) {
                                    $set('monthly_rent', $unit->monthly_rent);
                                    $set('security_deposit', $unit->security_deposit ?? 0);
                                }
                            })
                            ->helperText('Only vacant units can be leased. Selecting a unit fills in its rent and deposit.'),
                    ])
                    ->columns(2),

                Section::make('Tenant Information')
                    ->description('The tenant entering into this agreement.')
                    ->icon(Heroicon::OutlinedUserGroup)
                    ->schema([
                        Select::make('tenant_id')
                            ->label('Tenant')
                            ->options(fn (): array => self::tenantOptions())
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Search by name, email or phone.'),
                    ]),

                Section::make('Lease Details')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        TextInput::make('lease_number')
                            ->label('Lease number')
                            ->placeholder('Generated automatically on save')
                            ->disabled()
                            ->dehydrated(false)
                            ->prefixIcon(Heroicon::OutlinedHashtag),

                        Select::make('lease_status')
                            ->label('Status')
                            ->options(LeaseStatus::options())
                            ->default(LeaseStatus::Draft->value)
                            ->native(false)
                            ->required()
                            ->prefixIcon(Heroicon::OutlinedSignal)
                            ->helperText('Setting a lease to Active occupies the unit and starts billing.'),

                        DatePicker::make('start_date')
                            ->label('Start date')
                            ->required()
                            ->native(false)
                            ->prefixIcon(Heroicon::OutlinedCalendar),

                        DatePicker::make('end_date')
                            ->label('End date')
                            ->required()
                            ->native(false)
                            ->after('start_date')
                            ->prefixIcon(Heroicon::OutlinedCalendar)
                            ->helperText('Must be after the start date.'),

                        DatePicker::make('move_in_date')
                            ->label('Move-in date')
                            ->native(false)
                            ->prefixIcon(Heroicon::OutlinedArrowRightEndOnRectangle),

                        DatePicker::make('move_out_date')
                            ->label('Move-out date')
                            ->native(false)
                            ->afterOrEqual('move_in_date')
                            ->prefixIcon(Heroicon::OutlinedArrowLeftStartOnRectangle)
                            ->helperText('Cannot be earlier than the move-in date.'),

                        Select::make('renewal_type')
                            ->label('Renewal type')
                            ->options(RenewalType::options())
                            ->default(RenewalType::Manual->value)
                            ->native(false)
                            ->required()
                            ->prefixIcon(Heroicon::OutlinedArrowPath),
                    ])
                    ->columns(2),

                Section::make('Financial Details')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->schema([
                        TextInput::make('monthly_rent')
                            ->label('Monthly rent')
                            ->numeric()
                            ->prefix('NPR')
                            ->required()
                            ->rule('gt:0')
                            ->helperText('Must be greater than zero.'),

                        TextInput::make('security_deposit')
                            ->label('Security deposit')
                            ->numeric()
                            ->prefix('NPR')
                            ->default(0)
                            ->minValue(0)
                            ->helperText('Cannot be negative.'),

                        TextInput::make('payment_due_day')
                            ->label('Payment due day')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(31)
                            ->default(1)
                            ->required()
                            ->helperText('Day of the month rent is due.'),

                        TextInput::make('grace_period_days')
                            ->label('Grace period (days)')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(60)
                            ->default(0),

                        Select::make('late_fee_type')
                            ->label('Late fee type')
                            ->options(LateFeeType::options())
                            ->default(LateFeeType::Fixed->value)
                            ->native(false)
                            ->required(),

                        TextInput::make('late_fee_amount')
                            ->label('Late fee amount')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('Fixed amount or percentage, based on the type above.'),
                    ])
                    ->columns(2),

                Section::make('Contract')
                    ->icon(Heroicon::OutlinedPaperClip)
                    ->schema([
                        FileUpload::make('contract_file')
                            ->label('Signed contract (PDF)')
                            ->disk('local')
                            ->directory('lease-contracts')
                            ->visibility('private')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->downloadable()
                            ->openable()
                            ->helperText('PDF only, maximum 10MB. Stored privately.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Additional Information')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->schema([
                        Textarea::make('notes')
                            ->placeholder('Any special conditions, clauses, or remarks…')
                            ->rows(4)
                            ->maxLength(2000)
                            ->columnSpanFull(),
                    ]),
            ])
            ->columns(1);
    }

    /**
     * @return array<int|string, string>
     */
    private static function availableUnitOptions(Get $get, ?Lease $record = null): array
    {
        $propertyId = $get('property_id');

        if (! $propertyId && $record) {
            $propertyId = $record->property_id;
        }

        if (! $propertyId) {
            return [];
        }

        $user = Filament::auth()->user();

        return Unit::query()
            ->where('property_id', $propertyId)
            ->when(
                ! $user?->isAdmin(),
                fn (Builder $query): Builder => $query->whereHas(
                    'property',
                    fn (Builder $propertyQuery): Builder => $propertyQuery->where('landlord_id', $user?->getKey()),
                ),
            )
            ->where(function (Builder $query) use ($record): void {
                $query->where('status', UnitStatus::Vacant->value);

                if ($record?->unit_id) {
                    $query->orWhere('id', $record->unit_id);
                }
            })
            ->orderBy('unit_number')
            ->pluck('unit_number', 'id')
            ->all();
    }

    /**
     * @return array<int|string, string>
     */
    private static function propertyOptions(): array
    {
        $user = Filament::auth()->user();

        return Property::query()
            ->when(
                ! $user?->isAdmin(),
                fn (Builder $query): Builder => $query->where('landlord_id', $user?->getKey()),
            )
            ->orderBy('property_name')
            ->pluck('property_name', 'id')
            ->all();
    }

    /**
     * @return array<int|string, string>
     */
    private static function tenantOptions(): array
    {
        $user = Filament::auth()->user();

        return Tenant::query()
            ->when(
                ! $user?->isAdmin(),
                fn (Builder $query): Builder => $query->where('landlord_id', $user?->getKey()),
            )
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name', 'phone'])
            ->mapWithKeys(fn (Tenant $tenant): array => [
                $tenant->getKey() => trim($tenant->full_name.' — '.$tenant->phone),
            ])
            ->all();
    }
}
