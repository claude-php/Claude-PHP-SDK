<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

/**
 * Parsed and verified webhook event envelope.
 *
 * Mirrors Python src/anthropic/types/beta/unwrap_webhook_event.py.
 */
class UnwrapWebhookEvent
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'event',
        public readonly string $created_at = '',
        /** @var array<string, mixed> */
        public readonly array $data = [],
    ) {
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            id: $raw['id'] ?? '',
            type: $raw['type'] ?? 'event',
            created_at: $raw['created_at'] ?? '',
            data: $raw['data'] ?? [],
        );
    }
}
