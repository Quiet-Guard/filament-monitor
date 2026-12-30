<?php

namespace QuietGuard\FilamentMonitor;

use DateTimeImmutable;
use Illuminate\Support\Str;

/**
 * Turns an answer into plain values of known types. What is missing or of
 * another type becomes null, shown as unknown, never as a zero.
 */
final class Payload
{
    private const UPTIME_STATES = ['up', 'down', 'maintenance', 'stale', 'pending', 'not_monitored'];

    private const SEVERITIES = ['critical', 'high', 'medium', 'low', 'unknown'];

    public function __construct(private readonly string $url) {}

    /**
     * @return array<string, mixed>|null null when it is not an answer of this endpoint
     */
    public function read(string $endpoint, mixed $json): ?array
    {
        if (! is_array($json)) {
            return null;
        }

        return $endpoint === 'summary' ? $this->summary($json) : $this->rows($endpoint, $json);
    }

    /**
     * @param  array<mixed>  $json
     * @return array<string, mixed>|null
     */
    private function summary(array $json): ?array
    {
        if (! is_array($json['project'] ?? null) || ! is_array($json['uptime'] ?? null)) {
            return null;
        }

        return [
            'name' => $this->text(data_get($json, 'project.name')),
            'url' => $this->link(data_get($json, 'project.url')),
            'uptime' => $this->word(data_get($json, 'uptime.state'), self::UPTIME_STATES),
            'uptime_checked_at' => $this->date(data_get($json, 'uptime.checked_at')),
            'issues' => $this->count(data_get($json, 'issues.open')),
            'issues_url' => $this->link(data_get($json, 'issues.url')),
            'vulnerabilities' => $this->count(data_get($json, 'vulnerabilities.open')),
            'scanning' => $this->flag(data_get($json, 'vulnerabilities.scanning')),
            'vulnerabilities_url' => $this->link(data_get($json, 'vulnerabilities.url')),
            'exposures' => $this->count(data_get($json, 'exposures.open')),
            'exposures_checked' => $this->flag(data_get($json, 'exposures.checking')),
            'heartbeats' => $this->count(data_get($json, 'heartbeats.overdue')),
            'heartbeats_url' => $this->link(data_get($json, 'heartbeats.url')),
            'certificate_expires_at' => $this->date(data_get($json, 'certificate.expires_at')),
            'domain_expires_at' => $this->date(data_get($json, 'domain.expires_at')),
            'last_backup_at' => $this->date(data_get($json, 'backups.last_at')),
            'backups_included' => $this->flag(data_get($json, 'backups.included')),
            'backups_url' => $this->link(data_get($json, 'backups.url')),
        ];
    }

    /**
     * @param  array<mixed>  $json
     * @return array{total: int, rows: list<array<string, mixed>>}|null
     */
    private function rows(string $endpoint, array $json): ?array
    {
        $total = $this->count($json['total'] ?? null);

        if ($total === null || ! is_array($json['data'] ?? null)) {
            return null;
        }

        $rows = array_filter(array_slice($json['data'], 0, Client::PER_PAGE), is_array(...));

        return [
            'total' => $total,
            'rows' => array_values(array_map(fn (array $row): array => match ($endpoint) {
                'issues' => [
                    'class' => $this->text($row['class'] ?? null),
                    'times_seen' => $this->count($row['times_seen'] ?? null),
                    'first_seen_at' => $this->date($row['first_seen_at'] ?? null),
                    'last_seen_at' => $this->date($row['last_seen_at'] ?? null),
                    'url' => $this->link($row['url'] ?? null),
                ],
                'vulnerabilities' => [
                    'package' => $this->text($row['package'] ?? null),
                    'installed_version' => $this->text($row['installed_version'] ?? null, 40),
                    'severity' => $this->word($row['severity'] ?? null, self::SEVERITIES) ?? 'unknown',
                    'title' => $this->text($row['title'] ?? null, 300),
                    'cve' => $this->text($row['cve'] ?? null, 40),
                    'detected_at' => $this->date($row['detected_at'] ?? null),
                ],
                'backups' => [
                    'type' => $this->word($row['type'] ?? null, ['database', 'files']),
                    'name' => $this->text($row['name'] ?? null),
                    'size_bytes' => $this->count($row['size_bytes'] ?? null),
                    'created_at' => $this->date($row['created_at'] ?? null),
                ],
            }, $rows)),
        ];
    }

    /**
     * Control and formatting characters go too: one of them can turn the
     * reading order of a whole line around.
     */
    private function text(mixed $value, int $limit = 150): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim((string) preg_replace('/\p{C}+/u', ' ', $value));

        return $value === '' ? null : Str::limit($value, $limit, '…');
    }

    /**
     * @param  list<string>  $known
     */
    private function word(mixed $value, array $known): ?string
    {
        return in_array($value, $known, true) ? $value : null;
    }

    private function count(mixed $value): ?int
    {
        return is_int($value) && $value >= 0 ? $value : null;
    }

    private function flag(mixed $value): ?bool
    {
        return is_bool($value) ? $value : null;
    }

    /**
     * PHP turns the 99th of a month into a date of another year, which
     * another function then cannot read: only a date that comes back the same.
     */
    private function date(mixed $value): ?string
    {
        if (! is_string($value) || preg_match('/^[12]\d{3}-.*[+-](?:0\d|1[0-4]):[0-5]\d$/D', $value) !== 1) {
            return null;
        }

        return (DateTimeImmutable::createFromFormat(DATE_ATOM, $value) ?: null)?->format(DATE_ATOM) === $value ? $value : null;
    }

    /**
     * Kept only when it leads to the configured server: same scheme, same
     * host, same port. Compared as written, without parse_url(), which does
     * not read "https://evil.example\@quietguard.dev" the way browsers do.
     */
    private function link(mixed $value): ?string
    {
        $origin = '#^(https?://[^/?\#\\\\]+)(?:[/?\#]|$)#iD';

        return is_string($value)
            && strlen($value) <= 2000
            && preg_match($origin, $value, $link) === 1
            && preg_match($origin, $this->url, $server) === 1
            && strcasecmp($link[1], $server[1]) === 0
                ? $value
                : null;
    }
}
