<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * An execution thread within a session.
 */
class BetaManagedAgentsSessionThread
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'session_thread',
        public readonly string $session_id = '',
        public readonly string $status = '',
        public readonly string $created_at = '',
        public readonly string $updated_at = '',
        /** @var array<string, mixed> */
        public readonly array $agent = [],
        public readonly ?string $archived_at = null,
        public readonly ?string $parent_thread_id = null,
        /** @var array<string, mixed>|null */
        public readonly ?array $stats = null,
        /** @var array<string, mixed>|null */
        public readonly ?array $usage = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'session_thread',
            session_id: $data['session_id'] ?? '',
            status: $data['status'] ?? '',
            created_at: $data['created_at'] ?? '',
            updated_at: $data['updated_at'] ?? '',
            agent: $data['agent'] ?? [],
            archived_at: $data['archived_at'] ?? null,
            parent_thread_id: $data['parent_thread_id'] ?? null,
            stats: $data['stats'] ?? null,
            usage: $data['usage'] ?? null,
        );
    }
}
