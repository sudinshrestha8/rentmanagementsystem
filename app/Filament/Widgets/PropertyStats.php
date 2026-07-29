<?php

namespace App\Filament\Widgets;

use App\Enums\PropertyStatus;
use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Property;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PropertyStats extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', Property::class) ?? false;
    }

    protected function getStats(): array
    {
        $summary = PropertyResource::getEloquentQuery()
            ->withoutEagerLoads()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active',
                [PropertyStatus::Active->value],
            )
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as inactive',
                [PropertyStatus::Inactive->value],
            )
            ->first();

        return [
            Stat::make('Properties', number_format((int) ($summary?->total ?? 0)))
                ->description('Total properties in your portfolio')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary'),

            Stat::make('Active properties', number_format((int) ($summary?->active ?? 0)))
                ->description('Currently active')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Inactive properties', number_format((int) ($summary?->inactive ?? 0)))
                ->description('Currently inactive')
                ->descriptionIcon('heroicon-m-pause-circle')
                ->color('gray'),
        ];
    }
}
