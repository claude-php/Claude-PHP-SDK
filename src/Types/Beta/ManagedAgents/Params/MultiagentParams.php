<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * A coordinator topology: the session's primary thread orchestrates work by spawning session threads.
 *
 * Each entry in $agents is an agent ID string, an AgentParams array, or a MultiagentSelfParams array.
 * 1–20 entries, entries must reference distinct agents.
 */
class MultiagentParams
{
    /**
     * @param list<string|array<string, mixed>> $agents Roster entries
     * @param string $type Always 'coordinator'
     */
    public function __construct(
        public readonly array $agents,
        public readonly string $type = 'coordinator',
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'agents' => $this->agents,
        ];
    }
}
