<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * Cumulative token usage for a session thread across all turns.
 */
class BetaManagedAgentsSessionThreadUsage
{
    public function __construct(
        public readonly ?int $input_tokens = null,
        public readonly ?int $output_tokens = null,
        public readonly ?int $cache_read_input_tokens = null,
        /** @var array<string, mixed>|null */
        public readonly ?array $cache_creation = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            input_tokens: $data['input_tokens'] ?? null,
            output_tokens: $data['output_tokens'] ?? null,
            cache_read_input_tokens: $data['cache_read_input_tokens'] ?? null,
            cache_creation: $data['cache_creation'] ?? null,
        );
    }
}
