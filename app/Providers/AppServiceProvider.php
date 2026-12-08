<?php

namespace App\Providers;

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
        // The main pages use the Bootstrap layout (layouts/kasir), but Laravel's default
        // pagination markup is Tailwind-based. Without Tailwind loaded on those pages the
        // Prev/Next arrows render as oversized, unstyled SVGs and the links look broken.
        Paginator::useBootstrapFive();
    }
}
