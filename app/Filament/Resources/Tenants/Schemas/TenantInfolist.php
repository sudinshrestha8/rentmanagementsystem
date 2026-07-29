<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class TenantInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->icon(Heroicon::OutlinedUser)
                    ->schema([
                        ImageEntry::make('profile_photo')
                            ->label('Photo')
                            ->disk('public')
                            ->circular()
                            ->height(96),
                        TextEntry::make('full_name')
                            ->label('Name')
                            ->weight('bold'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('gender')
                            ->placeholder('—'),
                        TextEntry::make('date_of_birth')
                            ->label('Date of birth')
                            ->date()
                            ->placeholder('—'),
                        TextEntry::make('citizenship_number')
                            ->label('Citizenship number')
                            ->placeholder('—'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Contact Information')
                    ->icon(Heroicon::OutlinedPhone)
                    ->schema([
                        TextEntry::make('phone'),
                        TextEntry::make('email')
                            ->placeholder('—'),
                        TextEntry::make('permanent_address')
                            ->label('Permanent address')
                            ->placeholder('—')
                            ->columnSpanFull(),
                        TextEntry::make('emergency_contact_name')
                            ->label('Emergency contact')
                            ->placeholder('—'),
                        TextEntry::make('emergency_contact_phone')
                            ->label('Emergency phone')
                            ->placeholder('—'),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Section::make('Additional Information')
                    ->icon(Heroicon::OutlinedBriefcase)
                    ->schema([
                        TextEntry::make('occupation')
                            ->placeholder('—'),
                        TextEntry::make('company')
                            ->placeholder('—'),
                        TextEntry::make('landlord.name')
                            ->label('Landlord')
                            ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
                        TextEntry::make('notes')
                            ->placeholder('No notes provided.')
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Updated')
                            ->dateTime(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),
            ])
            ->columns(1);
    }
}
