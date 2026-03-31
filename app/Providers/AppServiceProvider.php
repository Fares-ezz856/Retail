<?php

namespace App\Providers;

use App\Http\Repositorys\BookingRepository;
use App\Http\Interfaces\BookingInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
          BookingInterface::class,
          BookingRepository::class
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
