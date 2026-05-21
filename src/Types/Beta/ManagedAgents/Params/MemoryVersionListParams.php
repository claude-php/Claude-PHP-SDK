<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for listing memory versions.
 */
class MemoryVersionListParams
{
    /**
     * @param string|null $memory_id Filter by memory ID
     * @param string|null $after_id Cursor for forward pagination
     * @param string|null $before_id Cursor for backward pagination
     * @param int|null $limit Max items per page
     * @param string|null $view 'basic' or 'full'
     */
    public function __construct(
        public readonly ?string $memory_id = null,
        public readonly ?string $after_id = null,
        public readonly ?string $before_id = null,
        public readonly ?int $limit = null,
        public readonly ?string $view = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'memory_id' => $this->memory_id,
            'after_id' => $this->after_id,
            'before_id' => $this->before_id,
            'limit' => $this->limit,
            'view' => $this->view,
        ], static fn ($v) => null !== $v);
    }
}
