<?php

namespace App\Providers;

use App\Contracts\PortfolioRepositoryInterface;
use App\Repositories\EloquentPortfolioRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            PortfolioRepositoryInterface::class,
            EloquentPortfolioRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
