<?php

declare(strict_types=1);

namespace ClaudePhp\Resources\Beta\MemoryStores;

use ClaudePhp\Resources\Resource;
use ClaudePhp\Utils\Path;

class MemoryVersions extends Resource
{
    private const BETA_HEADER = ['anthropic-beta' => 'managed-agents-2026-04-01'];

    public function retrieve(string $memoryStoreId, string $memoryVersionId): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memory_versions/{memory_version_id}?beta=true',
            ['memory_store_id' => $memoryStoreId, 'memory_version_id' => $memoryVersionId],
        );

        return $this->_get($path, null, self::BETA_HEADER);
    }

    public function list(string $memoryStoreId, array $params = []): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memory_versions?beta=true',
            ['memory_store_id' => $memoryStoreId],
        );

        return $this->_get($path, $params, self::BETA_HEADER);
    }

    public function redact(string $memoryStoreId, string $memoryVersionId): array
    {
        $path = Path::pathTemplate(
            '/memory_stores/{memory_store_id}/memory_versions/{memory_version_id}/redact?beta=true',
            ['memory_store_id' => $memoryStoreId, 'memory_version_id' => $memoryVersionId],
        );

        return $this->_post($path, [], self::BETA_HEADER);
    }
}
