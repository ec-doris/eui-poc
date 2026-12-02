<?php

namespace App\Providers;

use Illuminate\Foundation\DevCommands;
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
        $this->registerDevCommands();
    }

    /**
     * Rebuild the eUI Angular frontend into public/app on every change with `php artisan dev`,
     * so it is served by Laravel (Herd: http://eui-poc.test/app/) next to the API.
     *
     * The root Vite process is dropped: the eUI app is the only frontend.
     */
    private function registerDevCommands(): void
    {
        DevCommands::except('vite');

        DevCommands::register('npm --prefix frontend run watch', 'eui')->blue();
    }
}
