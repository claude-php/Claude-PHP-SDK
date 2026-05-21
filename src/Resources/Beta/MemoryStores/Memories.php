<?php

declare(strict_types=1);

namespace ClaudePhp\Resources\Beta\MemoryStores;

use ClaudePhp\Resources\Resource;
use ClaudePhp\Utils\Path;

class Memories extends Resource
{
    private const BETA_HEADER = ['anthropic-beta' => 'managed-agents-2026-04-01'];

    public function create(string $memoryStoreId, array $params = []): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memories?beta=true',
            ['memory_store_id' => $memoryStoreId],
        );

        return $this->_post($path, $params, self::BETA_HEADER);
    }

    public function retrieve(string $memoryStoreId, string $memoryId): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memories/{memory_id}?beta=true',
            ['memory_store_id' => $memoryStoreId, 'memory_id' => $memoryId],
        );

        return $this->_get($path, null, self::BETA_HEADER);
    }

    public function update(string $memoryStoreId, string $memoryId, array $params = []): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memories/{memory_id}?beta=true',
            ['memory_store_id' => $memoryStoreId, 'memory_id' => $memoryId],
        );

        return $this->_post($path, $params, self::BETA_HEADER);
    }

    public function list(string $memoryStoreId, array $params = []): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memories?beta=true',
            ['memory_store_id' => $memoryStoreId],
        );

        return $this->_get($path, $params, self::BETA_HEADER);
    }

    public function delete(string $memoryStoreId, string $memoryId): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memories/{memory_id}?beta=true',
            ['memory_store_id' => $memoryStoreId, 'memory_id' => $memoryId],
        );

        return $this->_delete($path, self::BETA_HEADER);
    }
}
