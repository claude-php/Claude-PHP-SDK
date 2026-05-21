<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents;

/**
 * Managed agent response object.
 */
class Agent
{
    public function __construct(
        public readonly string $id = '',
        public readonly string $type = 'agent',
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?string $model = null,
        public readonly ?array $model_config = null,
        public readonly ?array $skills = null,
        public readonly ?array $tools = null,
        public readonly ?array $mcp_servers = null,
        public readonly ?string $system_prompt = null,
        public readonly ?string $status = null,
        public readonly ?string $created_at = null,
        public readonly ?string $updated_at = null,
        public readonly ?string $archived_at = null,
        public readonly ?int $version = null,
        public readonly ?array $cloud_config = null,
        public readonly ?array $packages = null,
        public readonly ?array $environment = null,
        public readonly ?array $metadata = null,
        /** @var array<string, mixed>|null Coordinator topology (type='coordinator', agents=[...]). */
        public readonly ?array $multiagent = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            type: $data['type'] ?? 'agent',
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            model: $data['model'] ?? null,
            model_config: $data['model_config'] ?? null,
            skills: $data['skills'] ?? null,
            tools: $data['tools'] ?? null,
            mcp_servers: $data['mcp_servers'] ?? null,
            system_prompt: $data['system_prompt'] ?? null,
            status: $data['status'] ?? null,
            created_at: $data['created_at'] ?? null,
            updated_at: $data['updated_at'] ?? null,
            archived_at: $data['archived_at'] ?? null,
            version: $data['version'] ?? null,
            cloud_config: $data['cloud_config'] ?? null,
            packages: $data['packages'] ?? null,
            environment: $data['environment'] ?? null,
            metadata: $data['metadata'] ?? null,
            multiagent: $data['multiagent'] ?? null,
        );
    }
}
