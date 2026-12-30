<?php

namespace QuietGuard\FilamentMonitor;

/**
 * What Quiet Guard said, or why there is nothing to show.
 */
final class Answer
{
    /**
     * @param  array<string, mixed>|null  $data  null when there is nothing to show
     * @param  'missing_key'|'address'|'refused'|'unavailable'|'later'|null  $problem
     * @param  int|null  $at  when the answer was received, set only when it is an old one
     */
    public function __construct(
        public readonly ?array $data = null,
        public readonly ?string $problem = null,
        public readonly ?int $at = null,
    ) {}

    public function notice(): ?string
    {
        if ($this->data === null || $this->at === null) {
            return $this->problem === null ? null : Text::get("notice.{$this->problem}");
        }

        return Text::get($this->problem === null ? 'notice.old' : 'notice.old_unavailable', [
            'age' => Text::date("@{$this->at}")->diffForHumans(),
        ]);
    }
}
