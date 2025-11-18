<?php

namespace App\Providers;

use App\Services\BlockchainClient;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            BlockchainClient::class,
            fn() => BlockchainClient::make(),
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Simple authorization gate for admin-only order management
        Gate::define("manage-orders", function ($user) {
            return (bool) ($user->is_admin ?? false);
        });
    }
}
