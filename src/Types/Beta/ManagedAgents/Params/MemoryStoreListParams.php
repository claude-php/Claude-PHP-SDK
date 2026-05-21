<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for listing memory stores.
 */
class MemoryStoreListParams
{
    public function __construct(
        public readonly ?string $after_id = null,
        public readonly ?string $before_id = null,
        public readonly ?int $limit = null,
        public readonly ?string $name = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'after_id' => $this->after_id,
            'before_id' => $this->before_id,
            'limit' => $this->limit,
            'name' => $this->name,
        ], static fn ($v) => null !== $v);
    }
}
