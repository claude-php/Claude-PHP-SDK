<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * A memory_version object: one immutable, attributed row in a memory's append-only history.
 */
class BetaManagedAgentsMemoryVersion
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'memory_version',
        public readonly string $memory_id = '',
        public readonly string $memory_store_id = '',
        public readonly string $operation = '',
        public readonly string $created_at = '',
        public readonly ?string $content = null,
        public readonly ?string $content_sha256 = null,
        public readonly ?int $content_size_bytes = null,
        public readonly ?string $path = null,
        public readonly ?string $redacted_at = null,
        /** @var array<string, mixed>|null */
        public readonly ?array $created_by = null,
        /** @var array<string, mixed>|null */
        public readonly ?array $redacted_by = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'memory_version',
            memory_id: $data['memory_id'] ?? '',
            memory_store_id: $data['memory_store_id'] ?? '',
            operation: $data['operation'] ?? '',
            created_at: $data['created_at'] ?? '',
            content: $data['content'] ?? null,
            content_sha256: $data['content_sha256'] ?? null,
            content_size_bytes: $data['content_size_bytes'] ?? null,
            path: $data['path'] ?? null,
            redacted_at: $data['redacted_at'] ?? null,
            created_by: $data['created_by'] ?? null,
            redacted_by: $data['redacted_by'] ?? null,
        );
    }
}
