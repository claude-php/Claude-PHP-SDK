<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * Attribution for a write made by an agent during a session, through the mounted filesystem.
 */
class BetaManagedAgentsSessionActor
{
    public function __construct(
        public readonly string $type = 'session_actor',
        public readonly string $session_id = '',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'session_actor',
            session_id: $data['session_id'] ?? '',
        );
    }
}
