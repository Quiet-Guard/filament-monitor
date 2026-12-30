<?php

namespace QuietGuard\FilamentMonitor;

use Illuminate\Support\ServiceProvider;

class FilamentMonitorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/quiet-guard.php', 'quiet-guard');

        // One per request: the widgets loaded together share its answers, its pause and its time.
        $this->app->scoped(Client::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'quiet-guard');
    }
}
