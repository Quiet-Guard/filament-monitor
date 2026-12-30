<?php

namespace QuietGuard\FilamentMonitor\Widgets;

use Filament\Tables\Table;
use Livewire\Attributes\Lazy;
use QuietGuard\FilamentMonitor\Text;

#[Lazy(isolate: false)]
class IssuesWidget extends RecordsWidget
{
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->recordUrl(fn (array $record): ?string => $record['url'], shouldOpenInNewTab: true);
    }

    protected function endpoint(): string
    {
        return 'issues';
    }

    protected function columns(): array
    {
        return [
            $this->text('class')->wrap(),
            $this->text('times_seen')->formatStateUsing(fn (int $state): string => Text::number($state)),
            $this->date('first_seen_at'),
            $this->date('last_seen_at'),
        ];
    }

    protected function emptyReason(): string
    {
        return 'none';
    }
}
