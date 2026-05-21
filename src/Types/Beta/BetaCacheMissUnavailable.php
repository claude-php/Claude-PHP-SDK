<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

class BetaCacheMissUnavailable
{
    public function __construct(
        public readonly string $type = 'unavailable',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'unavailable',
        );
    }
}
