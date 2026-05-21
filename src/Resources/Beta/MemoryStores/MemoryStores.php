<?php

declare(strict_types=1);

namespace ClaudePhp\Resources\Beta\MemoryStores;

use ClaudePhp\Resources\Resource;
use ClaudePhp\Utils\Path;

class MemoryStores extends Resource
{
    private const BETA_HEADER = ['anthropic-beta' => 'managed-agents-2026-04-01'];

    public function create(array $params = []): array
    {
        return $this->_post('/memory_stores?beta=true', $params, self::BETA_HEADER);
    }

    public function retrieve(string $memoryStoreId): array
    {
        return $this->_get(
            Path::pathTemplate('/memory_stores/{memory_store_id}?beta=true', ['memory_store_id' => $memoryStoreId]),
            null,
            self::BETA_HEADER,
        );
    }

    public function update(string $memoryStoreId, array $params = []): array
    {
        return $this->_post(
            Path::pathTemplate('/memory_stores/{memory_store_id}?beta=true', ['memory_store_id' => $memoryStoreId]),
            $params,
            self::BETA_HEADER,
        );
    }

    public function list(array $params = []): array
    {
        return $this->_get('/memory_stores?beta=true', $params, self::BETA_HEADER);
    }

    public function delete(string $memoryStoreId): array
    {
        return $this->_delete(
            Path::pathTemplate('/memory_stores/{memory_store_id}?beta=true', ['memory_store_id' => $memoryStoreId]),
            self::BETA_HEADER,
        );
    }

    public function archive(string $memoryStoreId): array
    {
        return $this->_post(
            Path::pathTemplate('/memory_stores/{memory_store_id}/archive?beta=true', ['memory_store_id' => $memoryStoreId]),
            [],
            self::BETA_HEADER,
        );
    }

    public function memories(): Memories
    {
        return new Memories($this->client);
    }

    public function memoryVersions(): MemoryVersions
    {
        return new MemoryVersions($this->client);
    }
}
