<?php

namespace App\Providers;

use App\Models\Expense;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Policies\ExpensePolicy;
use App\Policies\LeasePolicy;
use App\Policies\PropertyPolicy;
use App\Policies\TenantPolicy;
use App\Policies\UnitPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        Gate::policy(Property::class, PropertyPolicy::class);
        Gate::policy(Unit::class, UnitPolicy::class);
        Gate::policy(Tenant::class, TenantPolicy::class);
        Gate::policy(Lease::class, LeasePolicy::class);
        Gate::policy(Expense::class, ExpensePolicy::class);

        Activity::creating(function (Activity $activity): void {
            if (! app()->bound('request')) {
                return;
            }

            $activity->properties = collect($activity->properties)->merge([
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });
    }
}
