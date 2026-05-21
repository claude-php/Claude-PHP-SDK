<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * Attribution for a write made by a human user through the Anthropic Console.
 */
class BetaManagedAgentsUserActor
{
    public function __construct(
        public readonly string $type = 'user_actor',
        public readonly string $user_id = '',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'user_actor',
            user_id: $data['user_id'] ?? '',
        );
    }
}
