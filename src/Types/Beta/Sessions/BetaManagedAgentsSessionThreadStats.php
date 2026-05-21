<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * Timing statistics for a session thread.
 */
class BetaManagedAgentsSessionThreadStats
{
    public function __construct(
        public readonly ?float $active_seconds = null,
        public readonly ?float $duration_seconds = null,
        public readonly ?float $startup_seconds = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            active_seconds: isset($data['active_seconds']) ? (float) $data['active_seconds'] : null,
            duration_seconds: isset($data['duration_seconds']) ? (float) $data['duration_seconds'] : null,
            startup_seconds: isset($data['startup_seconds']) ? (float) $data['startup_seconds'] : null,
        );
    }
}
