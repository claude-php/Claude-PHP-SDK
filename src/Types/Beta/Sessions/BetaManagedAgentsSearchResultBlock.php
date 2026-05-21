<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * A block containing a web search result.
 */
class BetaManagedAgentsSearchResultBlock
{
    public function __construct(
        public readonly string $type = 'search_result',
        public readonly string $source = '',
        public readonly string $title = '',
        /** @var list<array<string, mixed>> */
        public readonly array $content = [],
        /** @var array<string, mixed> */
        public readonly array $citations = [],
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'search_result',
            source: $data['source'] ?? '',
            title: $data['title'] ?? '',
            content: $data['content'] ?? [],
            citations: $data['citations'] ?? [],
        );
    }
}
