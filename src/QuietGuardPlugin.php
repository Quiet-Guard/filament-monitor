<?php

namespace QuietGuard\FilamentMonitor;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;

class QuietGuardPlugin implements Plugin
{
    private const ID = 'quiet-guard';

    private ?Closure $authorize = null;

    public static function make(): static
    {
        return app(static::class);
    }

    /**
     * Who may see the page: it lists vulnerabilities not fixed yet, and not
     * every user of a panel should read them.
     *
     * @param  Closure(): bool  $callback
     */
    public function authorize(Closure $callback): static
    {
        $this->authorize = $callback;

        return $this;
    }

    /**
     * Anything but a plain true refuses: a Gate response, for one, is an
     * object, so a denied one would pass a loose test.
     */
    public static function isAuthorized(): bool
    {
        $panel = Filament::getCurrentPanel();

        if (! $panel?->hasPlugin(self::ID)) {
            return false;
        }

        $authorize = $panel->getPlugin(self::ID)->authorize;

        return $authorize === null ? app()->environment('local') : $authorize() === true;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function register(Panel $panel): void
    {
        $panel
            ->pages([QuietGuardPage::class])
            ->livewireComponents(QuietGuardPage::WIDGETS);
    }

    public function boot(Panel $panel): void {}
}
