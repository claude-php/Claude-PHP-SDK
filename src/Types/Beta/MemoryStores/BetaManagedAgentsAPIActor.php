<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * Attribution for a write made directly via the public API (outside of any session).
 */
class BetaManagedAgentsAPIActor
{
    public function __construct(
        public readonly string $type = 'api_actor',
        public readonly string $api_key_id = '',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'api_actor',
            api_key_id: $data['api_key_id'] ?? '',
        );
    }
}
