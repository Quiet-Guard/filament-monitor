<?php

namespace QuietGuard\FilamentMonitor\Widgets;

use Livewire\Attributes\Lazy;
use QuietGuard\FilamentMonitor\Text;

#[Lazy(isolate: false)]
class VulnerabilitiesWidget extends RecordsWidget
{
    protected function endpoint(): string
    {
        return 'vulnerabilities';
    }

    protected function columns(): array
    {
        return [
            $this->text('package'),
            $this->text('installed_version'),
            $this->text('severity')
                ->badge()
                ->formatStateUsing(fn (string $state): string => Text::get("severity.{$state}"))
                ->color(fn (string $state): string => match (true) {
                    // As in the figures: an old answer loses its colours.
                    $this->answer()->at !== null => 'gray',
                    in_array($state, ['critical', 'high'], true) => 'danger',
                    $state === 'medium' => 'warning',
                    default => 'gray',
                }),
            $this->text('title')->wrap(),
            $this->text('cve'),
            $this->date('detected_at'),
        ];
    }

    /**
     * The list alone cannot tell "nothing found" from "nobody looked".
     */
    protected function emptyReason(): string
    {
        return match ($this->read('summary')->data['scanning'] ?? null) {
            true => 'none',
            false => 'not_scanned',
            null => 'none_listed',
        };
    }
}
