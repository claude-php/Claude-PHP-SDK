<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Vaults;

/**
 * Outcome of a refresh-token exchange attempted during credential validation.
 */
class BetaManagedAgentsRefreshObject
{
    public function __construct(
        public readonly string $status = '',
        /** @var array<string, mixed>|null */
        public readonly ?array $http_response = null,
        public readonly ?string $error = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            status: $data['status'] ?? '',
            http_response: $data['http_response'] ?? null,
            error: $data['error'] ?? null,
        );
    }
}
