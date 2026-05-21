<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * Text content within a search result.
 */
class BetaManagedAgentsSearchResultContent
{
    public function __construct(
        public readonly string $type = 'text',
        public readonly string $text = '',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'text',
            text: $data['text'] ?? '',
        );
    }
}
