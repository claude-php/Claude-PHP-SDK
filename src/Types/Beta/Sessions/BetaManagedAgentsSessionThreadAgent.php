<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * Resolved agent definition for a single session_thread.
 * Snapshot of the agent at thread creation time.
 */
class BetaManagedAgentsSessionThreadAgent
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'agent',
        public readonly string $name = '',
        public readonly int $version = 0,
        /** @var array<string, mixed> */
        public readonly array $model = [],
        /** @var list<array<string, mixed>> */
        public readonly array $skills = [],
        /** @var list<array<string, mixed>> */
        public readonly array $tools = [],
        /** @var list<array<string, mixed>> */
        public readonly array $mcp_servers = [],
        public readonly ?string $description = null,
        public readonly ?string $system = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'agent',
            name: $data['name'] ?? '',
            version: $data['version'] ?? 0,
            model: $data['model'] ?? [],
            skills: $data['skills'] ?? [],
            tools: $data['tools'] ?? [],
            mcp_servers: $data['mcp_servers'] ?? [],
            description: $data['description'] ?? null,
            system: $data['system'] ?? null,
        );
    }
}
