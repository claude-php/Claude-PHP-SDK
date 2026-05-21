<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Sessions;

/**
 * SessionThreadStatus enum values.
 */
class BetaManagedAgentsSessionThreadStatus
{
    public const RUNNING = 'running';
    public const IDLE = 'idle';
    public const RESCHEDULING = 'rescheduling';
    public const TERMINATED = 'terminated';
}
