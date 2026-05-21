<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for deleting a memory.
 */
class MemoryDeleteParams
{
    /**
     * @param array<string, mixed>|null $precondition Optimistic-concurrency precondition
     */
    public function __construct(
        public readonly ?array $precondition = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'precondition' => $this->precondition,
        ], static fn ($v) => null !== $v);
    }
}
