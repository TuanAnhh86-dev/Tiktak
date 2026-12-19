<?php

namespace App\Providers;

use App\Mail\BrevoTransport;
use App\Mail\GoogleAppsScriptTransport;
use Illuminate\Support\Facades\Mail;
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
        Mail::extend('brevo', function (array $config = []) {
            return new BrevoTransport((string) ($config['key'] ?? config('services.brevo.key', '')));
        });

        Mail::extend('gas', function (array $config = []) {
            return new GoogleAppsScriptTransport(
                (string) ($config['url'] ?? config('services.gas.url', '')),
                (string) ($config['token'] ?? config('services.gas.token', '')),
            );
        });
    }
}
