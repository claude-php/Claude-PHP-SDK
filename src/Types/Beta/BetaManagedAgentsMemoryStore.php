<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

/**
 * A memory_store: a named container for agent memories, scoped to a workspace.
 */
class BetaManagedAgentsMemoryStore
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'memory_store',
        public readonly string $name = '',
        public readonly string $created_at = '',
        public readonly string $updated_at = '',
        public readonly ?string $archived_at = null,
        public readonly ?string $description = null,
        /** @var array<string, string>|null */
        public readonly ?array $metadata = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'memory_store',
            name: $data['name'] ?? '',
            created_at: $data['created_at'] ?? '',
            updated_at: $data['updated_at'] ?? '',
            archived_at: $data['archived_at'] ?? null,
            description: $data['description'] ?? null,
            metadata: $data['metadata'] ?? null,
        );
    }
}
