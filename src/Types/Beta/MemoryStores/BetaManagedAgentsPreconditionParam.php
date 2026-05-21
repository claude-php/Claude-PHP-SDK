<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * Optimistic-concurrency precondition for memory updates.
 */
class BetaManagedAgentsPreconditionParam
{
    public function __construct(
        public readonly string $type = 'content_sha256',
        public readonly ?string $content_sha256 = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type,
            'content_sha256' => $this->content_sha256,
        ], static fn ($v) => null !== $v);
    }
}
