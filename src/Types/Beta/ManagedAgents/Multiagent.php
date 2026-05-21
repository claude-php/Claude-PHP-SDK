<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents;

/**
 * Resolved coordinator topology with a concrete agent roster.
 */
class Multiagent
{
    public function __construct(
        public readonly string $type = 'coordinator',
        /** @var list<array<string, mixed>> */
        public readonly array $agents = [],
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'coordinator',
            agents: $data['agents'] ?? [],
        );
    }
}
