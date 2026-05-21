<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for creating a memory within a memory store.
 */
class MemoryCreateParams
{
    /**
     * @param string $path Hierarchical path (e.g. /projects/foo/notes.md)
     * @param string $content UTF-8 text content (max 100 kB)
     */
    public function __construct(
        public readonly string $path,
        public readonly string $content,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'path' => $this->path,
            'content' => $this->content,
        ];
    }
}
