<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

/**
 * Request-level diagnostics param.
 *
 * Pass with `diagnostics` key in BetaMessages::create() to opt in to
 * cache-miss diagnosis. Requires the cache-diagnosis-2026-04-07 beta header.
 *
 * Mirrors Python src/anthropic/types/beta/beta_diagnostics_param.py.
 */
class BetaDiagnosticsParam
{
    public function __construct(
        public readonly ?string $previous_message_id = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'previous_message_id' => $this->previous_message_id,
        ], static fn ($v) => null !== $v);
    }
}
