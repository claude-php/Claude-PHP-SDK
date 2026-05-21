<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Vaults;

/**
 * HTTP response captured during a token refresh attempt.
 */
class BetaManagedAgentsRefreshHttpResponse
{
    public function __construct(
        public readonly int $status_code = 0,
        public readonly ?string $body = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            status_code: $data['status_code'] ?? 0,
            body: $data['body'] ?? null,
        );
    }
}
