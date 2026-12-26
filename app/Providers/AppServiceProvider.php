<?php

namespace App\Providers;

<<<<<<< HEAD
=======
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
>>>>>>> fc2a73ee6d1fa1a08dca5b716838a4a4a1896548
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
<<<<<<< HEAD
    /**
     * Register any application services.
     */
=======
>>>>>>> fc2a73ee6d1fa1a08dca5b716838a4a4a1896548
    public function register(): void
    {
        //
    }

<<<<<<< HEAD
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
=======
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');
>>>>>>> fc2a73ee6d1fa1a08dca5b716838a4a4a1896548
    }
}
