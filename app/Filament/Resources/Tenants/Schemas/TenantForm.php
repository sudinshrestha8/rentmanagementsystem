<?php

namespace App\Filament\Resources\Tenants\Schemas;

use App\Enums\TenantGender;
use App\Enums\TenantStatus;
use App\Models\Tenant;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\Rules\Unique;

class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->icon(Heroicon::OutlinedUser)
                    ->schema([
                        FileUpload::make('profile_photo')
                            ->label('Profile photo')
                            ->image()
                            ->imageEditor()
                            ->avatar()
                            ->directory('tenant-photos')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->columnSpanFull(),

                        TextInput::make('first_name')
                            ->label('First name')
                            ->required()
                            ->maxLength(100)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeString(...)),

                        TextInput::make('last_name')
                            ->label('Last name')
                            ->required()
                            ->maxLength(100)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeString(...)),

                        TextInput::make('citizenship_number')
                            ->label('Citizenship number')
                            ->maxLength(100)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...)),

                        Select::make('gender')
                            ->options(TenantGender::options())
                            ->native(false),

                        DatePicker::make('date_of_birth')
                            ->label('Date of birth')
                            ->native(false)
                            ->maxDate(now()->subDay())
                            ->displayFormat('M j, Y'),

                        Select::make('status')
                            ->options(TenantStatus::options())
                            ->native(false)
                            ->default(TenantStatus::Active->value)
                            ->required(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Contact Information')
                    ->icon(Heroicon::OutlinedPhone)
                    ->schema([
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...))
                            ->unique(
                                table: Tenant::class,
                                column: 'email',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (
                                    Unique $rule,
                                    ?Tenant $record,
                                ): Unique => $rule->where(
                                    'landlord_id',
                                    $record?->landlord_id ?? Filament::auth()->id(),
                                ),
                            ),

                        TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->maxLength(30)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeString(...))
                            ->unique(
                                table: Tenant::class,
                                column: 'phone',
                                ignoreRecord: true,
                                modifyRuleUsing: fn (
                                    Unique $rule,
                                    ?Tenant $record,
                                ): Unique => $rule->where(
                                    'landlord_id',
                                    $record?->landlord_id ?? Filament::auth()->id(),
                                ),
                            ),

                        Textarea::make('permanent_address')
                            ->label('Permanent address')
                            ->maxLength(1000)
                            ->rows(3)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...))
                            ->columnSpanFull(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Emergency Contact')
                    ->icon(Heroicon::OutlinedShieldCheck)
                    ->schema([
                        TextInput::make('emergency_contact_name')
                            ->label('Contact name')
                            ->maxLength(255)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...)),

                        TextInput::make('emergency_contact_phone')
                            ->label('Contact phone')
                            ->tel()
                            ->maxLength(30)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...)),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Additional Information')
                    ->icon(Heroicon::OutlinedBriefcase)
                    ->schema([
                        TextInput::make('occupation')
                            ->maxLength(150)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...)),

                        TextInput::make('company')
                            ->maxLength(255)
                            ->trim()
                            ->dehydrateStateUsing(self::sanitizeNullableString(...)),

                        Textarea::make('notes')
                            ->maxLength(2000)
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
