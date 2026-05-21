<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Sentinel roster entry meaning "the agent that owns this configuration".
 */
class MultiagentSelfParams
{
    public function __construct(
        public readonly string $type = 'self',
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return ['type' => $this->type];
    }
}
