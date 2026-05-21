<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

/**
 * Confirmation that a memory_store was deleted.
 */
class BetaManagedAgentsDeletedMemoryStore
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'memory_store_deleted',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'memory_store_deleted',
        );
    }
}
