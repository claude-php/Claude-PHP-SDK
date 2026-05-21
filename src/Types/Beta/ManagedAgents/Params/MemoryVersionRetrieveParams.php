<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents\Params;

/**
 * Parameters for retrieving a single memory version.
 */
class MemoryVersionRetrieveParams
{
    /**
     * @param string|null $view 'basic' or 'full' to include content
     */
    public function __construct(
        public readonly ?string $view = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'view' => $this->view,
        ], static fn ($v) => null !== $v);
    }
}
