<?php

namespace App\Filament\Widgets;

use App\Enums\LeaseStatus;
use App\Filament\Resources\Leases\LeaseResource;
use App\Models\Lease;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class LeaseStats extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    public static function canView(): bool
    {
        return auth()->user()?->can('viewAny', Lease::class) ?? false;
    }

    protected function getStats(): array
    {
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $summary = LeaseResource::getEloquentQuery()
            ->withoutEagerLoads()
            ->selectRaw('SUM(CASE WHEN lease_status = ? THEN 1 ELSE 0 END) as active_count', [LeaseStatus::Active->value])
            ->selectRaw(
                'SUM(CASE WHEN lease_status = ? AND end_date BETWEEN ? AND ? THEN 1 ELSE 0 END) as expiring_count',
                [LeaseStatus::Active->value, $monthStart, $monthEnd],
            )
            ->selectRaw('SUM(CASE WHEN lease_status = ? THEN 1 ELSE 0 END) as expired_count', [LeaseStatus::Expired->value])
            ->selectRaw('SUM(CASE WHEN lease_status = ? THEN 1 ELSE 0 END) as pending_count', [LeaseStatus::Pending->value])
            ->selectRaw('SUM(CASE WHEN lease_status = ? THEN monthly_rent ELSE 0 END) as monthly_income', [LeaseStatus::Active->value])
            ->first();

        return [
            Stat::make('Active leases', number_format((int) ($summary?->active_count ?? 0)))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Expiring this month', number_format((int) ($summary?->expiring_count ?? 0)))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('Expired leases', number_format((int) ($summary?->expired_count ?? 0)))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
            Stat::make('Pending leases', number_format((int) ($summary?->pending_count ?? 0)))
                ->descriptionIcon('heroicon-m-pause-circle')
                ->color('warning'),
            Stat::make('Monthly rental income', 'NPR '.number_format((float) ($summary?->monthly_income ?? 0), 2))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
        ];
    }
}
