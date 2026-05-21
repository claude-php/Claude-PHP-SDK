<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Vaults;

/**
 * Result of live-probing a credential against its configured MCP server.
 */
class BetaManagedAgentsCredentialValidation
{
    public function __construct(
        public readonly string $credential_id = '',
        public readonly string $type = 'vault_credential_validation',
        public readonly string $vault_id = '',
        public readonly string $status = '',
        public readonly string $validated_at = '',
        public readonly bool $has_refresh_token = false,
        /** @var array<string, mixed>|null */
        public readonly ?array $mcp_probe = null,
        /** @var array<string, mixed>|null */
        public readonly ?array $refresh = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            credential_id: $data['credential_id'] ?? '',
            type: $data['type'] ?? 'vault_credential_validation',
            vault_id: $data['vault_id'] ?? '',
            status: $data['status'] ?? '',
            validated_at: $data['validated_at'] ?? '',
            has_refresh_token: $data['has_refresh_token'] ?? false,
            mcp_probe: $data['mcp_probe'] ?? null,
            refresh: $data['refresh'] ?? null,
        );
    }
}
