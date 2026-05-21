<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

/**
 * Response envelope for request-level diagnostics.
 *
 * Present (possibly null) whenever the caller supplied `diagnostics` on the request.
 * Mirrors Python src/anthropic/types/beta/beta_diagnostics.py.
 */
class BetaDiagnostics
{
    public function __construct(
        /** @var array<string, mixed>|null Discriminated union keyed by 'type' */
        public readonly ?array $cache_miss_reason = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            cache_miss_reason: $data['cache_miss_reason'] ?? null,
        );
    }
}
