<?php

namespace App\Filament\Widgets;

use App\Enums\TenantStatus;
use App\Filament\Resources\Tenants\TenantResource;
use App\Models\Tenant;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TenantStats extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', Tenant::class) ?? false;
    }

    protected function getStats(): array
    {
        $summary = TenantResource::getEloquentQuery()
            ->withoutEagerLoads()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active', [TenantStatus::Active->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as inactive', [TenantStatus::Inactive->value])
            ->first();

        return [
            Stat::make('Total tenants', number_format((int) ($summary?->total ?? 0)))
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
            Stat::make('Active tenants', number_format((int) ($summary?->active ?? 0)))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Inactive tenants', number_format((int) ($summary?->inactive ?? 0)))
                ->descriptionIcon('heroicon-m-pause-circle')
                ->color('gray'),
        ];
    }
}
