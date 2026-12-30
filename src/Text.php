<?php

namespace QuietGuard\FilamentMonitor;

use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Number;

/**
 * Words, dates and numbers in one language, the closest to the panel's.
 */
final class Text
{
    /**
     * @param  array<string, string>  $replace
     */
    public static function get(string $key, array $replace = []): string
    {
        return __("quiet-guard::page.{$key}", $replace, self::locale());
    }

    public static function date(string $date): Carbon
    {
        return Carbon::parse($date)->setTimezone(FilamentTimezone::get())->locale(self::locale());
    }

    public static function number(int|float $number): string
    {
        return Number::format($number, maxPrecision: 1, locale: self::locale());
    }

    /**
     * fr_CA reads fr. A language nobody translated reads the host's fallback,
     * then English, rather than the names of the keys.
     */
    private static function locale(): string
    {
        $locale = app()->getLocale();

        foreach ([$locale, substr($locale, 0, 2), (string) config('app.fallback_locale')] as $candidate) {
            if (Lang::hasForLocale('quiet-guard::page.nothing_to_show', $candidate)) {
                return $candidate;
            }
        }

        return 'en';
    }
}
