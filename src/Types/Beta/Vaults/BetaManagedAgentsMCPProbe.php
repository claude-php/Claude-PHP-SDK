<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Vaults;

/**
 * The failing step of an MCP validation probe.
 */
class BetaManagedAgentsMCPProbe
{
    public function __construct(
        public readonly string $step = '',
        public readonly ?string $error = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            step: $data['step'] ?? '',
            error: $data['error'] ?? null,
        );
    }
}
