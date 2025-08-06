<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Ad;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;
use App\Policies\AdPolicy;
use App\Observers\AdObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
    protected $policies = [
    Ad::class => AdPolicy::class,
];

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
  Route::aliasMiddleware('isAdmin', IsAdmin::class);
  Ad::observe(AdObserver::class);
}
}
