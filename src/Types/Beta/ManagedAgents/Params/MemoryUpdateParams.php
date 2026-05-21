<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for updating a memory.
 */
class MemoryUpdateParams
{
    /**
     * @param string|null $content New UTF-8 text content (max 100 kB)
     * @param string|null $path New hierarchical path
     * @param array<string, mixed>|null $precondition Optimistic-concurrency precondition
     */
    public function __construct(
        public readonly ?string $content = null,
        public readonly ?string $path = null,
        public readonly ?array $precondition = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'content' => $this->content,
            'path' => $this->path,
            'precondition' => $this->precondition,
        ], static fn ($v) => null !== $v);
    }
}
