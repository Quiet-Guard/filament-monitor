<?php

namespace QuietGuard\FilamentMonitor\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Pagination\LengthAwarePaginator;
use QuietGuard\FilamentMonitor\Answer;
use QuietGuard\FilamentMonitor\Client;
use QuietGuard\FilamentMonitor\Text;

abstract class RecordsWidget extends TableWidget
{
    use ReadsQuietGuard;

    protected int|string|array $columnSpan = 'full';

    abstract protected function endpoint(): string;

    /**
     * @return array<Column>
     */
    abstract protected function columns(): array;

    /**
     * The key of the sentence shown when Quiet Guard lists nothing.
     */
    abstract protected function emptyReason(): string;

    public function table(Table $table): Table
    {
        return $table
            ->heading(Text::get("{$this->endpoint()}.heading"))
            ->description(fn (): ?string => $this->answer()->data === null ? null : $this->answer()->notice())
            ->queryStringIdentifier($this->endpoint())
            ->records(fn (): LengthAwarePaginator => $this->paginator())
            ->columns($this->columns())
            ->paginated([Client::PER_PAGE])
            ->emptyStateIcon(fn (): Heroicon => $this->answer()->data === null ? Heroicon::OutlinedExclamationTriangle : Heroicon::OutlinedShieldCheck)
            ->emptyStateHeading(fn (): string => Text::get("{$this->emptyKey()}"))
            ->emptyStateDescription(fn (): ?string => $this->answer()->data === null ? $this->answer()->notice() : null);
    }

    protected function text(string $name): TextColumn
    {
        return TextColumn::make($name)->label(Text::get("{$this->endpoint()}.{$name}"))->placeholder('—');
    }

    protected function date(string $name): TextColumn
    {
        return $this->text($name)->formatStateUsing(fn (string $state): string => Text::date($state)->isoFormat('lll'));
    }

    protected function answer(): Answer
    {
        return $this->read($this->endpoint(), $this->page());
    }

    /**
     * The page number comes from the address bar.
     */
    private function page(): int
    {
        $page = $this->getPage($this->getTablePaginationPageName());

        return is_numeric($page) ? (int) min(max($page, 1), Client::MAX_PAGE) : 1;
    }

    private function paginator(): LengthAwarePaginator
    {
        $data = $this->answer()->data ?? ['total' => 0, 'rows' => []];

        return new LengthAwarePaginator(
            $data['rows'],
            min($data['total'], Client::PER_PAGE * Client::MAX_PAGE),
            Client::PER_PAGE,
            $this->page(),
            ['pageName' => $this->getTablePaginationPageName()],
        );
    }

    private function emptyKey(): string
    {
        $data = $this->answer()->data;

        return match (true) {
            $data === null => 'nothing_to_show',
            $data['total'] > 0 => 'empty_page',
            default => "{$this->endpoint()}.{$this->emptyReason()}",
        };
    }
}
