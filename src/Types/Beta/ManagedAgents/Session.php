<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents;

/**
 * Managed agent session response object.
 */
class Session
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'session',
        public readonly ?string $agent_id = null,
        public readonly ?string $status = null,
        public readonly ?string $name = null,
        public readonly ?array $stats = null,
        public readonly ?array $usage = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?string $archived_at = null,
        public readonly ?array $metadata = null,
        /** @var array<string, mixed>|null Resolved coordinator topology (multiagent coordinator). */
        public readonly ?array $multiagent = null,
        /** @var list<array<string, mixed>> Per-outcome evaluation state. */
        public readonly array $outcome_evaluations = [],
        /** @var list<string> Vault IDs attached to the session. */
        public readonly array $vault_ids = [],
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'session',
            agent_id: $data['agent_id'] ?? null,
            status: $data['status'] ?? null,
            name: $data['name'] ?? null,
            stats: $data['stats'] ?? null,
            usage: $data['usage'] ?? null,
            created_at: $data['created_at'] ?? null,
            updated_at: $data['updated_at'] ?? null,
            archived_at: $data['archived_at'] ?? null,
            metadata: $data['metadata'] ?? null,
            multiagent: $data['multiagent'] ?? null,
            outcome_evaluations: $data['outcome_evaluations'] ?? [],
            vault_ids: $data['vault_ids'] ?? [],
        );
    }
}
