<?php

namespace App\Providers;

use App\Events\PropertyCreated;
use App\Events\PropertyDeleted;
use App\Events\PropertyUpdated;
use App\Listeners\LogPropertyActivity;
use App\Models\Property;
use App\Policies\PropertyPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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

        Event::listen(PropertyCreated::class, [LogPropertyActivity::class, 'handleCreated']);
        Event::listen(PropertyUpdated::class, [LogPropertyActivity::class, 'handleUpdated']);
        Event::listen(PropertyDeleted::class, [LogPropertyActivity::class, 'handleDeleted']);
    }
}
