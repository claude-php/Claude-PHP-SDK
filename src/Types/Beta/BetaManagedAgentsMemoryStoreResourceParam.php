<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

/**
 * Parameters for attaching a memory store to an agent session.
 */
class BetaManagedAgentsMemoryStoreResourceParam
{
    public function __construct(
        public readonly string $memory_store_id,
        public readonly string $type = 'memory_store',
        public readonly ?string $access = null,
        public readonly ?string $instructions = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'memory_store_id' => $this->memory_store_id,
            'type' => $this->type,
            'access' => $this->access,
            'instructions' => $this->instructions,
        ], static fn ($v) => null !== $v);
    }
}
