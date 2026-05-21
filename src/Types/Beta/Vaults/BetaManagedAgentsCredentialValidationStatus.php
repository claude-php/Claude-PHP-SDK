<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\Vaults;

/**
 * Overall verdict of a credential validation probe.
 */
class BetaManagedAgentsCredentialValidationStatus
{
    public const VALID = 'valid';
    public const INVALID = 'invalid';
    public const UNKNOWN = 'unknown';
}
