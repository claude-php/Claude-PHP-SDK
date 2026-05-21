<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta;

class BetaWebhookVaultCredentialRefreshFailedEventData
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'vault_credential.refresh_failed',
        public readonly string $organization_id = '',
        public readonly string $workspace_id = '',
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'vault_credential.refresh_failed',
            organization_id: $data['organization_id'] ?? '',
            workspace_id: $data['workspace_id'] ?? '',
        );
    }
}
