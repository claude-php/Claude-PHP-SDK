<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for creating a memory store.
 */
class MemoryStoreCreateParams
{
    /**
     * @param string $name Human-readable name (1–255 chars)
     * @param string|null $description Free-text description (up to 1024 chars)
     * @param array<string, string>|null $metadata Arbitrary key-value tags (up to 16 pairs)
     */
    public function __construct(
        public readonly string $name,
        public readonly ?string $description = null,
        public readonly ?array $metadata = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'description' => $this->description,
            'metadata' => $this->metadata,
        ], static fn ($v) => null !== $v);
    }
}
