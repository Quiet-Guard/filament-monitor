<?php

namespace QuietGuard\FilamentMonitor;

use Closure;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use RuntimeException;
use Throwable;

/**
 * Reads Quiet Guard, and never throws: whatever goes wrong becomes an Answer
 * that says so.
 */
class Client
{
    public const PER_PAGE = 25;

    public const MAX_PAGE = 1000;

    private const HOSTED_URL = 'https://quietguard.dev';

    private const ENDPOINTS = ['summary', 'issues', 'vulnerabilities', 'backups'];

    private const FRESH_SECONDS = 300;

    private const KEPT_SECONDS = 86400;

    /** Pages kept per table, the last ones fetched and the first: the cache entry stays small. */
    private const KEPT_PAGES = 10;

    private const PAUSE_SECONDS = 60;

    private const MAX_PAUSE_SECONDS = 300;

    /** Past this time spent waiting, one request makes no other call: with the timeout, five seconds at most. */
    private const PATIENCE_SECONDS = 2;

    private const POLL_SECONDS = 0.1;

    /** Less than the patience: a list somebody else holds leaves the next ones their call. */
    private const POLLING_SECONDS = 1.5;

    /** Longer than any wait for an answer, a slow DNS included. */
    private const LOCK_SECONDS = 30;

    private const MAX_BYTES = 250_000;

    /** @var array<string, Answer> */
    private array $answers = [];

    /** @var array<string, string> the pauses again, for a request whose cache store is down */
    private array $pauses = [];

    private float $waited = 0;

    public function get(string $endpoint, int $page = 1): Answer
    {
        return $this->answers["{$endpoint}.{$page}"] ??= $this->answer($endpoint, $page);
    }

    private function answer(string $endpoint, int $page): Answer
    {
        $start = hrtime(true);

        if ($this->key() === '') {
            return new Answer(problem: 'missing_key');
        }

        // Without a scheme curl would send the key over plain http.
        if (preg_match('#^https?://#i', $this->url()) !== 1) {
            return new Answer(problem: 'address');
        }

        $pause = $this->paused('all') ?? $this->paused($endpoint);

        if ($pause === 'refused') {
            return new Answer(problem: 'refused');
        }

        $pages = $this->kept($endpoint);
        $kept = $pages[$page] ?? null;

        if ($kept !== null && $this->age($kept) < self::FRESH_SECONDS) {
            return new Answer($kept['data']);
        }

        // A page past the end is not worth a call: the last answer, whatever its page, says where the end is.
        $last = reset($pages);

        if ($page > 1 && $last && $this->age($last) < self::FRESH_SECONDS && $last['data']['total'] <= ($page - 1) * self::PER_PAGE) {
            return new Answer(['total' => $last['data']['total'], 'rows' => []]);
        }

        $old = $kept !== null && $this->age($kept) < self::KEPT_SECONDS ? $kept : null;

        if ($pause !== null) {
            return $this->fallback($old, $pause);
        }

        if ($this->waited > self::PATIENCE_SECONDS) {
            return $this->fallback($old);
        }

        // One visitor asks. The others read the old answer, or wait for the first one.
        $lock = $this->lock("{$endpoint}.{$page}");

        if ($lock !== null && $this->cache(fn () => $lock->get()) === false) {
            if ($old !== null || $this->waited > self::POLLING_SECONDS) {
                return $this->fallback($old);
            }

            Sleep::for(self::POLL_SECONDS)->seconds();
            // What the cache store takes to answer counts too. Never zero, for a host that fakes Sleep.
            $this->waited += max(self::POLL_SECONDS, (hrtime(true) - $start) / 1e9);

            return $this->answer($endpoint, $page);
        }

        try {
            return $this->fetch($endpoint, $page, $old);
        } finally {
            $this->cache(fn () => $lock?->release());
        }
    }

    /**
     * What to show when nobody asked Quiet Guard, or in vain.
     *
     * @param  array{at: int, data: array<string, mixed>}|null  $old
     */
    private function fallback(?array $old, ?string $problem = null): Answer
    {
        return $old === null ? new Answer(problem: $problem ?? 'later') : new Answer($old['data'], $problem, $old['at']);
    }

    /**
     * @param  array{at: int, data: array<string, mixed>}|null  $old
     */
    private function fetch(string $endpoint, int $page, ?array $old): Answer
    {
        $status = 0;
        $retryAfter = 0;
        $data = null;
        $start = hrtime(true);

        try {
            $response = $this->request($endpoint, $page);
            $status = $response->status();
            $retryAfter = (int) $response->header('Retry-After');
            // A real answer is four levels deep; nesting is what makes a small body huge in memory.
            $data = $status === 200
                ? (new Payload($this->url()))->read($endpoint, json_decode($response->body(), true, 8))
                : null;
        } catch (Throwable) {
            // Not reported: the message of a bad header carries the key.
        }

        $this->waited += (hrtime(true) - $start) / 1e9;

        if ($data !== null) {
            $this->keep($endpoint, $page, $data);

            return new Answer($data);
        }

        if ($status === 401 || $status === 403) {
            foreach (self::ENDPOINTS as $name) {
                $this->cache(fn ($cache) => $cache->forget($this->name($name)));
            }

            $this->pause('all', 'refused', self::PAUSE_SECONDS);

            return new Answer(problem: 'refused');
        }

        $problem = $status === 404 || ($status >= 300 && $status < 400) ? 'address' : 'unavailable';

        // No answer, or "not now", holds for all; one broken list does not take the others with it.
        $this->pause(
            in_array($status, [0, 429, 503], true) ? 'all' : $endpoint,
            $problem,
            min(max($retryAfter, self::PAUSE_SECONDS), self::MAX_PAUSE_SECONDS),
        );

        return $this->fallback($old, $problem);
    }

    private function request(string $endpoint, int $page): Response
    {
        return Http::withToken($this->key())
            ->acceptJson()
            ->withoutRedirecting()
            ->connectTimeout(2)
            ->timeout(3)
            ->withOptions([
                // Nothing to unpack: a small compressed body can hold a huge one.
                'decode_content' => false,
                'progress' => function (int|float $total, int|float $received): void {
                    if (max($total, $received) > self::MAX_BYTES) {
                        throw new RuntimeException('Answer too large.');
                    }
                },
            ])
            ->get($this->url()."/api/v1/read/{$endpoint}", $endpoint === 'summary' ? [] : ['page' => $page]);
    }

    /**
     * The pages of one endpoint live in one entry, so a refused key can erase
     * them all without knowing which ones were read.
     *
     * @return array<int, array{at: int, data: array<string, mixed>}>
     */
    private function kept(string $endpoint): array
    {
        $pages = $this->cache(fn ($cache) => $cache->get($this->name($endpoint)));

        return is_array($pages) ? $pages : [];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function keep(string $endpoint, int $page, array $data): void
    {
        $pages = [$page => ['at' => now()->getTimestamp(), 'data' => $data]] + $this->kept($endpoint);
        // The first page is the one everybody opens: somebody reading the tenth never drops it.
        $pages = array_slice($pages, 0, self::KEPT_PAGES, preserve_keys: true) + array_intersect_key($pages, [1 => true]);

        $this->cache(fn ($cache) => $cache->put($this->name($endpoint), $pages, self::KEPT_SECONDS));
    }

    /**
     * A clock set back makes an answer old, never fresh for longer.
     *
     * @param  array{at: int, data: array<string, mixed>}  $kept
     */
    private function age(array $kept): int
    {
        $age = now()->getTimestamp() - $kept['at'];

        return $age < 0 ? self::FRESH_SECONDS : $age;
    }

    private function paused(string $scope): ?string
    {
        return $this->pauses[$scope] ?? $this->cache(fn ($cache) => $cache->get($this->name("pause.{$scope}")));
    }

    private function pause(string $scope, string $problem, int $seconds): void
    {
        $this->pauses[$scope] = $problem;
        $this->cache(fn ($cache) => $cache->put($this->name("pause.{$scope}"), $problem, $seconds));
    }

    private function lock(string $name): ?Lock
    {
        return $this->cache(fn ($cache) => $cache->getStore() instanceof LockProvider
            ? $cache->getStore()->lock($this->name("{$name}.lock"), self::LOCK_SECONDS)
            : null);
    }

    /**
     * A cache store that is down costs a call to Quiet Guard, not the page.
     */
    private function cache(Closure $use): mixed
    {
        try {
            return $use(Cache::store());
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * The "1" is the shape of what is kept: raise it when Payload changes.
     */
    private function name(string $name): string
    {
        return 'quiet-guard.1.'.hash('sha256', $this->url().'|'.$this->key()).".{$name}";
    }

    private function key(): string
    {
        return trim((string) config('quiet-guard.key'));
    }

    /**
     * Same reading of MONITOR_URL as the Quiet Guard SDK: a trailing slash or
     * /api/v1 is dropped, and empty means the hosted service.
     */
    private function url(): string
    {
        $url = rtrim(trim((string) config('quiet-guard.url')), '/');

        return $url === '' ? self::HOSTED_URL : (string) preg_replace('#/api(/v\d+)?$#i', '', $url);
    }
}
