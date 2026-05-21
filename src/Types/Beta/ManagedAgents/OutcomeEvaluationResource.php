<?php

declare(strict_types=1);

namespace ClaudePhp\Types\Beta\ManagedAgents;

/**
 * Evaluation state for a single outcome defined via a define_outcome event.
 */
class OutcomeEvaluationResource
{
    public function __construct(
        public readonly string $outcome_id = '',
        public readonly string $type = 'outcome_evaluation',
        public readonly string $description = '',
        public readonly string $result = '',
        public readonly int $iteration = 0,
        public readonly ?string $explanation = null,
        public readonly ?string $completed_at = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            outcome_id: $data['outcome_id'] ?? '',
            type: $data['type'] ?? 'outcome_evaluation',
            description: $data['description'] ?? '',
            result: $data['result'] ?? '',
            iteration: $data['iteration'] ?? 0,
            explanation: $data['explanation'] ?? null,
            completed_at: $data['completed_at'] ?? null,
        );
    }
}
