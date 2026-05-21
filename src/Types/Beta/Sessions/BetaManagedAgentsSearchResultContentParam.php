<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * Text content within a search result (request param).
 */
class BetaManagedAgentsSearchResultContentParam
{
    public function __construct(
        public readonly string $text,
        public readonly string $type = 'text',
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'text' => $this->text,
        ];
    }
}
