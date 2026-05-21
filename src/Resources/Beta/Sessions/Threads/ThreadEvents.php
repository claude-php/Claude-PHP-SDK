<?php

declare(strict_types=1);

namespace ClaudePhp\Resources\Beta\Sessions\Threads;

use ClaudePhp\Resources\Resource;
use ClaudePhp\Utils\Path;

class ThreadEvents extends Resource
{
    private const BETA_HEADER = ['anthropic-beta' => 'managed-agents-2026-04-01'];

    public function list(string $sessionId, string $threadId, array $params = []): array
    {
        $path = Path::pathTemplate(
            '/sessions/{session_id}/threads/{thread_id}/events?beta=true',
            ['session_id' => $sessionId, 'thread_id' => $threadId],
        );

        return $this->_get($path, $params, self::BETA_HEADER);
    }

    /**
     * Stream events from a session thread.
     *
     * @return \ClaudePhp\Responses\StreamResponse
     */
    public function stream(string $sessionId, string $threadId, array $params = [])
    {
        $path = Path::pathTemplate(
            '/sessions/{session_id}/threads/{thread_id}/stream?beta=true',
            ['session_id' => $sessionId, 'thread_id' => $threadId],
        );

        return $this->_postStream($path, $params, self::BETA_HEADER);
    }
}
