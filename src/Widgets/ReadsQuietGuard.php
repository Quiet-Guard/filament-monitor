<?php

namespace QuietGuard\FilamentMonitor\Widgets;

use QuietGuard\FilamentMonitor\Answer;
use QuietGuard\FilamentMonitor\Client;
use QuietGuard\FilamentMonitor\QuietGuardPlugin;

trait ReadsQuietGuard
{
    public static function canView(): bool
    {
        return QuietGuardPlugin::isAuthorized();
    }

    /**
     * Checked here too: each update of a widget is a request of its own, and
     * the first versions of Filament 4 only ask canView() to draw the page.
     */
    protected function read(string $endpoint, int $page = 1): Answer
    {
        abort_unless(static::canView(), 403);

        return app(Client::class)->get($endpoint, $page);
    }
}
