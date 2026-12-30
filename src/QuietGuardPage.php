<?php

namespace QuietGuard\FilamentMonitor;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use QuietGuard\FilamentMonitor\Widgets\BackupsWidget;
use QuietGuard\FilamentMonitor\Widgets\IssuesWidget;
use QuietGuard\FilamentMonitor\Widgets\StatusWidget;
use QuietGuard\FilamentMonitor\Widgets\VulnerabilitiesWidget;

class QuietGuardPage extends Page
{
    public const WIDGETS = [
        StatusWidget::class,
        IssuesWidget::class,
        VulnerabilitiesWidget::class,
        BackupsWidget::class,
    ];

    protected static ?string $title = 'Quiet Guard';

    protected static ?string $slug = 'quiet-guard';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    public static function canAccess(): bool
    {
        return QuietGuardPlugin::isAuthorized();
    }

    protected function getHeaderWidgets(): array
    {
        return self::WIDGETS;
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }
}
