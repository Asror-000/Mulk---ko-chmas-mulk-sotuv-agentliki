<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Property;
use App\Models\Ourcontact;
use Illuminate\Support\Facades\View;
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
        View::share(
            'agentCount',
            User::where('role', 'agent')->count()
        );

        View::share(
            'propertyCount',
            Property::where('status', 'assigned')->count()
        );

        View::share(
            'propertySoldCount',
            Property::where('status', 'sold')->count()
        );

        View::share(
            'propertyAllCount',
            Property::all()->count()
        );

        View::share('ourcontacts',\App\Models\Ourcontact::all());
    }
}
