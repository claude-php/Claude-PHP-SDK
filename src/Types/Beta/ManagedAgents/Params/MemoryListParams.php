<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for listing memories within a memory store.
 */
class MemoryListParams
{
    /**
     * @param string|null $after_id Cursor for forward pagination
     * @param string|null $before_id Cursor for backward pagination
     * @param int|null $depth Directory depth limit for rollup
     * @param int|null $limit Max items per page
     * @param string|null $path_prefix Filter by path prefix
     * @param string|null $view 'basic' or 'full'
     */
    public function __construct(
        public readonly ?string $after_id = null,
        public readonly ?string $before_id = null,
        public readonly ?int $depth = null,
        public readonly ?int $limit = null,
        public readonly ?string $path_prefix = null,
        public readonly ?string $view = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'after_id' => $this->after_id,
            'before_id' => $this->before_id,
            'depth' => $this->depth,
            'limit' => $this->limit,
            'path_prefix' => $this->path_prefix,
            'view' => $this->view,
        ], static fn ($v) => null !== $v);
    }
}
