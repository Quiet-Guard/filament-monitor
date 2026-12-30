# Quiet Guard: Filament page

One page in your own Filament panel with what [Quiet Guard](https://quietguard.dev) knows about your site: uptime, open issues, known vulnerabilities, exposed files, late scheduled tasks, certificate, domain and backups. It only reads. Handling an issue, reading its message and its trace, or restoring a backup happens in Quiet Guard: an issue opens its page there, and each figure its section.

## Requirements

- PHP 8.2+
- Laravel 11, 12 or 13
- Filament 4 or 5
- a project in Quiet Guard on a paid plan, whatever sends its errors

It needs neither the Quiet Guard SDK nor a table, a migration or a stylesheet.

## Installation

```bash
composer require quiet-guard/filament-monitor
```

In Quiet Guard, open the settings of the project and create a key of the **read** kind. Then, in the `.env` of your application:

```env
MONITOR_READ_KEY=your-read-key
```

This is not `MONITOR_KEY`, which sends errors and cannot read.

Add the plugin to the panel, and say who may see the page:

```php
use QuietGuard\FilamentMonitor\QuietGuardPlugin;

$panel->plugin(
    QuietGuardPlugin::make()
        ->authorize(fn (): bool => (bool) auth()->user()?->is_admin)
);
```

**Without `authorize()`, the page only exists in the `local` environment.** It lists vulnerabilities that are not fixed yet, and not every user of a panel should read them. The function must return `true`: any other value refuses.

## What happens when Quiet Guard does not answer

Your panel does not wait for it. The page opens first and its content is loaded after. A call is given up after three seconds, a whole load after five. After a failure no other call is made for a minute, and the last known answer stays on the page for up to a day, with its age and without its colours. When only one list fails, the others go on. When Quiet Guard is slow, a list may say it is not read yet: reload the page.

An answer is kept for five minutes in the default cache store of your application, and one visitor at a time asks for a given list: the others read the last answer, or wait a second or two for the first one. The store has to keep what it is given from one request to the next, which `array` and `null` do not: with them every visit calls again, and some lists may never load. Quiet Guard accepts sixty calls a minute per project.

When you revoke the key in Quiet Guard, or leave the paid plans, the page notices at its next call, within a few minutes, and erases what it had read with it.

One limit: a name server that does not answer can hold the loading of the content longer than five seconds, because PHP waits for it.

## What the page never shows

Messages, traces, request data, log lines and the content of backups do not leave Quiet Guard by this way, whether your team encrypts its data or not. The page shows no more than your plan includes.

The read key stays on your server. It is never sent to the browser.

## Self-hosted server

```env
MONITOR_URL=https://monitor.example.com
```

Write the address the browser uses, scheme included: without `https://` or `http://` no call is made, and a link that leads elsewhere is not shown.

## Languages

English, French and Spanish, after the locale of your application. Any other language reads your fallback locale if it is one of the three, English otherwise.

## License

MIT.
