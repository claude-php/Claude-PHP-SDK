<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents;

/**
 * A resolved agent reference with a concrete version.
 */
class AgentReference
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'agent',
        public readonly int $version = 0,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'agent',
            version: $data['version'] ?? 0,
        );
    }
}
