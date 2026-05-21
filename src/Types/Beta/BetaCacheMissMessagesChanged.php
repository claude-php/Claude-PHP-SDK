<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

class BetaCacheMissMessagesChanged
{
    public function __construct(
        public readonly string $type = 'messages_changed',
        public readonly int $cache_missed_input_tokens = 0,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'messages_changed',
            cache_missed_input_tokens: $data['cache_missed_input_tokens'] ?? 0,
        );
    }
}
