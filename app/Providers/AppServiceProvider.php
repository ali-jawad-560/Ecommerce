<?php

namespace App\Providers;

use App\Models\User;
use Gate;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();
        Gate::define("isAdmin", function (User $user) {
            return $user->userType === 'admin';
        });
        Gate::define("isBuyer", function (User $user) {
            return $user->userType === 'buyer';
        });
        Gate::define("isSeller", function (User $user) {
            return $user->userType === 'seller';
        });
    }
}
