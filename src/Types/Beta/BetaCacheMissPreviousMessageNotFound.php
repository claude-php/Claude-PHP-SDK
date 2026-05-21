<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

class BetaCacheMissPreviousMessageNotFound
{
    public function __construct(
        public readonly string $type = 'previous_message_not_found',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: $data['type'] ?? 'previous_message_not_found',
        );
    }
}
