<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * Citation settings for a search result (request param).
 */
class BetaManagedAgentsSearchResultCitationsParam
{
    public function __construct(
        public readonly bool $enabled,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return ['enabled' => $this->enabled];
    }
}
