<?php

namespace App\Filament\Resources\Leases\Schemas;

use App\Models\Lease;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LeaseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lease Summary')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        TextEntry::make('lease_number')
                            ->label('Lease number')
                            ->weight('bold')
                            ->copyable(),
                        TextEntry::make('lease_status')
                            ->label('Status')
                            ->badge(),
                        TextEntry::make('renewal_type')
                            ->label('Renewal')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('signed_at')
                            ->label('Signed at')
                            ->dateTime('M j, Y g:i A')
                            ->placeholder('Not signed'),
                    ])
                    ->columns(2),

                Section::make('Tenant Information')
                    ->icon(Heroicon::OutlinedUserGroup)
                    ->schema([
                        TextEntry::make('tenant.full_name')
                            ->label('Tenant'),
                        TextEntry::make('tenant.email')
                            ->label('Email')
                            ->placeholder('—')
                            ->copyable(),
                        TextEntry::make('tenant.phone')
                            ->label('Phone')
                            ->copyable(),
                        TextEntry::make('tenant.status')
                            ->label('Tenant status')
                            ->badge(),
                    ])
                    ->columns(2),

                Section::make('Property & Unit')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->schema([
                        TextEntry::make('property.property_name')
                            ->label('Property'),
                        TextEntry::make('property.full_address')
                            ->label('Address')
                            ->placeholder('—'),
                        TextEntry::make('unit.unit_number')
                            ->label('Unit'),
                        TextEntry::make('unit.status')
                            ->label('Unit status')
                            ->badge(),
                    ])
                    ->columns(2),

                Section::make('Financial Summary')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->schema([
                        TextEntry::make('monthly_rent')
                            ->label('Monthly rent')
                            ->money('NPR'),
                        TextEntry::make('security_deposit')
                            ->label('Security deposit')
                            ->money('NPR'),
                        TextEntry::make('payment_due_day')
                            ->label('Payment due day')
                            ->formatStateUsing(fn (int $state): string => 'Day '.$state),
                        TextEntry::make('grace_period_days')
                            ->label('Grace period')
                            ->suffix(' days'),
                        TextEntry::make('late_fee_type')
                            ->label('Late fee type')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('late_fee_amount')
                            ->label('Late fee amount')
                            ->numeric(decimalPlaces: 2),
                    ])
                    ->columns(3),

                Section::make('Lease Timeline')
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->schema([
                        TextEntry::make('start_date')
                            ->label('Start')
                            ->date('M j, Y'),
                        TextEntry::make('end_date')
                            ->label('End')
                            ->date('M j, Y'),
                        TextEntry::make('move_in_date')
                            ->label('Move-in')
                            ->date('M j, Y')
                            ->placeholder('—'),
                        TextEntry::make('move_out_date')
                            ->label('Move-out')
                            ->date('M j, Y')
                            ->placeholder('—'),
                    ])
                    ->columns(2),

                Section::make('Contract')
                    ->icon(Heroicon::OutlinedPaperClip)
                    ->schema([
                        IconEntry::make('contract_file')
                            ->label('Contract uploaded')
                            ->state(fn (Lease $record): bool => filled($record->contract_file))
                            ->boolean(),
                        TextEntry::make('contract_file')
                            ->label('File')
                            ->placeholder('No contract uploaded')
                            ->formatStateUsing(fn (?string $state): string => $state ? basename($state) : '—'),
                    ])
                    ->columns(2),

                Section::make('Payment Schedule')
                    ->icon(Heroicon::OutlinedCreditCard)
                    ->schema([
                        TextEntry::make('payment_schedule_placeholder')
                            ->hiddenLabel()
                            ->state('Payment schedule will appear here once the Payment module is enabled.')
                            ->color('gray')
                            ->columnSpanFull(),
                    ]),

                Section::make('Renewal History')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->schema([
                        TextEntry::make('previousLease.lease_number')
                            ->label('Renewed from')
                            ->placeholder('Original lease (no predecessor)'),
                        TextEntry::make('renewals_count')
                            ->label('Renewals created')
                            ->state(fn (Lease $record): int => $record->renewals()->count()),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
