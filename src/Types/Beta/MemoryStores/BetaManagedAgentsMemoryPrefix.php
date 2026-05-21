<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * A rolled-up directory marker returned by List memories when depth is set.
 */
class BetaManagedAgentsMemoryPrefix
{
    public function __construct(
        public readonly string $type = 'memory_prefix',
        public readonly string $path = '',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'memory_prefix',
            path: $data['path'] ?? '',
        );
    }
}
