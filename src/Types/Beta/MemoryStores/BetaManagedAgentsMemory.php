<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * A memory object: a single text document at a hierarchical path inside a memory store.
 */
class BetaManagedAgentsMemory
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'memory',
        public readonly string $memory_store_id = '',
        public readonly string $memory_version_id = '',
        public readonly string $path = '',
        public readonly string $content_sha256 = '',
        public readonly int $content_size_bytes = 0,
        public readonly string $created_at = '',
        public readonly string $updated_at = '',
        public readonly ?string $content = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'memory',
            memory_store_id: $data['memory_store_id'] ?? '',
            memory_version_id: $data['memory_version_id'] ?? '',
            path: $data['path'] ?? '',
            content_sha256: $data['content_sha256'] ?? '',
            content_size_bytes: $data['content_size_bytes'] ?? 0,
            created_at: $data['created_at'] ?? '',
            updated_at: $data['updated_at'] ?? '',
            content: $data['content'] ?? null,
        );
    }
}
