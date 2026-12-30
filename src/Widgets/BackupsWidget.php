<?php

namespace QuietGuard\FilamentMonitor\Widgets;

use Livewire\Attributes\Lazy;
use QuietGuard\FilamentMonitor\Text;

#[Lazy(isolate: false)]
class BackupsWidget extends RecordsWidget
{
    protected function endpoint(): string
    {
        return 'backups';
    }

    protected function columns(): array
    {
        return [
            $this->text('name')->wrap(),
            $this->text('type')->formatStateUsing(fn (string $state): string => Text::get("backups.types.{$state}")),
            $this->text('size_bytes')->formatStateUsing(fn (int $state): string => $this->size($state)),
            $this->date('created_at'),
        ];
    }

    protected function emptyReason(): string
    {
        return ($this->read('summary')->data['backups_included'] ?? null) === false ? 'not_included' : 'none';
    }

    /**
     * Thousands, as Quiet Guard counts them. Number::fileSize() writes "MB"
     * and a decimal point in every language.
     */
    private function size(int $bytes): string
    {
        $units = explode('|', Text::get('backups.units'));
        $rank = $bytes < 1000 ? 0 : min((int) floor(log($bytes, 1000)), count($units) - 1);

        return Text::number($bytes / 1000 ** $rank)."\u{00A0}".$units[$rank];
    }
}
