<?php

namespace App\Providers;

use App\Events\PdfProgress;
use App\Listeners\listenPdfProgress;
use Illuminate\Support\Facades\Event;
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
        Event::listen(
            PdfProgress::class,
            listenPdfProgress::class
        );
    }
}
