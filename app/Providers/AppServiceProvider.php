<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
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
        // Run seeders on first request if no users exist
        if (app()->environment('production') && Schema::hasTable('users') && \App\Models\User::count() === 0) {
            try {
                Artisan::call('db:seed', ['--force' => true]);
            } catch (\Exception $e) {
                // Silent fail if database not ready
            }
        }
    }
}
