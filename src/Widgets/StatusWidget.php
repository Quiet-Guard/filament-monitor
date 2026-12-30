<?php

namespace QuietGuard\FilamentMonitor\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\Lazy;
use QuietGuard\FilamentMonitor\Text;

#[Lazy(isolate: false)]
class StatusWidget extends StatsOverviewWidget
{
    use ReadsQuietGuard;

    private const EXPIRES_SOON_DAYS = 14;

    protected ?string $pollingInterval = null;

    protected int|array|null $columns = ['@xl' => 2, '@4xl' => 4, '!@lg' => 2, '!@xl' => 4];

    protected function getHeading(): ?string
    {
        return $this->read('summary')->data['name'] ?? Text::get('status.heading');
    }

    protected function getDescription(): ?string
    {
        return $this->read('summary')->notice();
    }

    protected function getStats(): array
    {
        $data = $this->read('summary')->data;

        if ($data === null) {
            return [];
        }

        return [
            $this->uptime($data),
            $this->count('issues', $data['issues'], url: $data['issues_url']),
            $this->count('vulnerabilities', $data['vulnerabilities'], $data['scanning'], $data['vulnerabilities_url']),
            // Listed on the same page of Quiet Guard as the vulnerabilities.
            $this->count('exposures', $data['exposures'], $data['exposures_checked'], $data['vulnerabilities_url']),
            $this->count('heartbeats', $data['heartbeats'], url: $data['heartbeats_url']),
            $this->expiry('certificate', $data['certificate_expires_at'], $data['url']),
            $this->expiry('domain', $data['domain_expires_at'], $data['url']),
            $this->backup($data),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function uptime(array $data): Stat
    {
        $state = $data['uptime'];

        return $this->stat(
            'uptime',
            Text::get('status.'.($state === null ? 'unknown' : "uptime.{$state}")),
            $data['uptime_checked_at'] === null ? null : Text::get('status.checked', ['age' => $this->ago($data['uptime_checked_at'])]),
            match ($state) {
                'up' => 'success',
                'down' => 'danger',
                'maintenance', 'stale' => 'warning',
                default => 'gray',
            },
            $data['url'],
        );
    }

    /**
     * A zero is only good news when somebody looked: $looked is false when
     * the plan or the project switches the check off, null when the server
     * does not say.
     */
    private function count(string $name, ?int $count, ?bool $looked = true, ?string $url = null): Stat
    {
        if ($count === null || ($count === 0 && $looked !== true)) {
            $reason = $count === 0 && $looked === false ? "{$name}.off" : 'unknown';

            return $this->stat($name, '—', Text::get("status.{$reason}"), 'gray', $url);
        }

        return $this->stat(
            $name,
            Text::number($count),
            Text::get("status.{$name}.".($count === 0 ? 'none' : 'some')),
            $count === 0 ? 'success' : 'danger',
            $url,
        );
    }

    private function expiry(string $name, ?string $date, ?string $url): Stat
    {
        if ($date === null) {
            return $this->stat($name, '—', Text::get('status.unknown'), 'gray', $url);
        }

        $at = Text::date($date);

        return $this->stat($name, $at->isoFormat('ll'), $at->diffForHumans(), match (true) {
            $at->isPast() => 'danger',
            $at->lessThan(now()->addDays(self::EXPIRES_SOON_DAYS)) => 'warning',
            default => 'success',
        }, $url);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function backup(array $data): Stat
    {
        $at = $data['last_backup_at'];

        if ($at !== null) {
            return $this->stat('backups', $this->ago($at), Text::date($at)->isoFormat('lll'), 'gray', $data['backups_url']);
        }

        return $this->stat('backups', '—', Text::get('status.'.match ($data['backups_included']) {
            true => 'backups.none',
            false => 'backups.off',
            null => 'unknown',
        }), 'gray', $data['backups_url']);
    }

    /**
     * An old answer keeps its words and loses its colours: nobody vouches for it any more.
     */
    private function stat(string $name, string $value, ?string $description, string $color, ?string $url): Stat
    {
        return Stat::make(Text::get("status.{$name}.label"), $value)
            ->description($description)
            ->color($this->read('summary')->at === null ? $color : 'gray')
            ->url($url, shouldOpenInNewTab: true);
    }

    private function ago(string $date): string
    {
        return Text::date($date)->diffForHumans();
    }
}
