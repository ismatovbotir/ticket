<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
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
        // MySQL 5.6 (utf8mb4) caps index keys at 767 bytes; the default 255-char
        // string length overflows that on unique/indexed columns.
        Schema::defaultStringLength(191);
    }
}
