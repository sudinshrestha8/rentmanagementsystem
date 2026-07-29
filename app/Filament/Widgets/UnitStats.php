<?php

namespace App\Filament\Widgets;

use App\Enums\UnitStatus;
use App\Filament\Resources\Units\UnitResource;
use App\Models\Unit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UnitStats extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', Unit::class) ?? false;
    }

    protected function getStats(): array
    {
        $summary = UnitResource::getEloquentQuery()
            ->withoutEagerLoads()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as vacant', [UnitStatus::Vacant->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as occupied', [UnitStatus::Occupied->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as maintenance', [UnitStatus::Maintenance->value])
            ->first();

        return [
            Stat::make('Total units', number_format((int) ($summary?->total ?? 0)))
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('primary'),
            Stat::make('Vacant units', number_format((int) ($summary?->vacant ?? 0)))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Occupied units', number_format((int) ($summary?->occupied ?? 0)))
                ->descriptionIcon('heroicon-m-key')
                ->color('primary'),
            Stat::make('Maintenance units', number_format((int) ($summary?->maintenance ?? 0)))
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('warning'),
        ];
    }
}
