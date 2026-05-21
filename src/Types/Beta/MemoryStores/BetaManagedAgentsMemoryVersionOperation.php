<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\MemoryStores;

/**
 * The kind of mutation a memory_version records.
 */
class BetaManagedAgentsMemoryVersionOperation
{
    public const CREATED = 'created';
    public const MODIFIED = 'modified';
    public const DELETED = 'deleted';
}
