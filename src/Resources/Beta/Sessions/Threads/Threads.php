<?php

declare(strict_types=1);

namespace ClaudePhp\Resources\Beta\Sessions\Threads;

use ClaudePhp\Resources\Resource;
use ClaudePhp\Utils\Path;

class Threads extends Resource
{
    private const BETA_HEADER = ['anthropic-beta' => 'managed-agents-2026-04-01'];

    public function retrieve(string $sessionId, string $threadId): array
    {
        $path = Path::pathTemplate(
            '/sessions/{session_id}/threads/{thread_id}?beta=true',
            ['session_id' => $sessionId, 'thread_id' => $threadId],
        );

        return $this->_get($path, null, self::BETA_HEADER);
    }

    public function list(string $sessionId, array $params = []): array
    {
        $path = Path::pathTemplate('/sessions/{session_id}/threads?beta=true', ['session_id' => $sessionId]);

        return $this->_get($path, $params, self::BETA_HEADER);
    }

    public function archive(string $sessionId, string $threadId): array
    {
        $path = Path::pathTemplate(
            '/sessions/{session_id}/threads/{thread_id}/archive?beta=true',
            ['session_id' => $sessionId, 'thread_id' => $threadId],
        );

        return $this->_post($path, [], self::BETA_HEADER);
    }

    public function events(): ThreadEvents
    {
        return new ThreadEvents($this->client);
    }
}
