<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * Citation settings for a search result.
 */
class BetaManagedAgentsSearchResultCitations
{
    public function __construct(
        public readonly bool $enabled = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            enabled: $data['enabled'] ?? false,
        );
    }
}
