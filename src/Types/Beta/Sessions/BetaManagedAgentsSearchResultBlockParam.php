<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * A block containing a web search result (request param).
 */
class BetaManagedAgentsSearchResultBlockParam
{
    /**
     * @param string $source The URL source of the search result
     * @param string $title The title of the search result
     * @param list<array<string, mixed>> $content Array of text content blocks
     * @param array<string, mixed> $citations Citation settings
     * @param string $type Always 'search_result'
     */
    public function __construct(
        public readonly string $source,
        public readonly string $title,
        public readonly array $content,
        public readonly array $citations,
        public readonly string $type = 'search_result',
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'source' => $this->source,
            'title' => $this->title,
            'content' => $this->content,
            'citations' => $this->citations,
        ];
    }
}
