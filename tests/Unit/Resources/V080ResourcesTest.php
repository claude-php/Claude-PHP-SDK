<?php

declare(strict_types=1);

namespace ClaudePhp\Tests\Unit\Resources;

use ClaudePhp\ClaudePhp;
use ClaudePhp\Resources\Beta\Beta;
use ClaudePhp\Resources\Beta\MemoryStores\Memories;
use ClaudePhp\Resources\Beta\MemoryStores\MemoryStores;
use ClaudePhp\Resources\Beta\MemoryStores\MemoryVersions;
use ClaudePhp\Resources\Beta\Sessions\Sessions;
use ClaudePhp\Resources\Beta\Sessions\Threads\ThreadEvents;
use ClaudePhp\Resources\Beta\Sessions\Threads\Threads;
use ClaudePhp\Resources\Beta\Vaults\Credentials;
use ClaudePhp\Resources\Beta\Webhooks;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for v0.8.0 parity resources:
 * MemoryStores, Webhooks, Sessions\Threads, Credentials::mcpOAuthValidate.
 */
class V080ResourcesTest extends TestCase
{
    private ClaudePhp $client;

    protected function setUp(): void
    {
        $this->client = new ClaudePhp(apiKey: 'sk-ant-test');
    }

    // ── Beta root ────────────────────────────────────────────────────────────

    public function testBetaExposesMemoryStores(): void
    {
        $this->assertInstanceOf(MemoryStores::class, $this->client->beta()->memoryStores());
    }

    public function testBetaExposesWebhooks(): void
    {
        $this->assertInstanceOf(Webhooks::class, $this->client->beta()->webhooks());
    }

    // ── MemoryStores sub-resources ────────────────────────────────────────────

    public function testMemoryStoresExposesMemories(): void
    {
        $this->assertInstanceOf(Memories::class, $this->client->beta()->memoryStores()->memories());
    }

    public function testMemoryStoresExposesMemoryVersions(): void
    {
        $this->assertInstanceOf(MemoryVersions::class, $this->client->beta()->memoryStores()->memoryVersions());
    }

    // ── Sessions threads ──────────────────────────────────────────────────────

    public function testSessionsExposesThreads(): void
    {
        $this->assertInstanceOf(Threads::class, $this->client->beta()->sessions()->threads());
    }

    public function testThreadsExposesEvents(): void
    {
        $threads = $this->client->beta()->sessions()->threads();
        $this->assertInstanceOf(ThreadEvents::class, $threads->events());
    }

    // ── Vaults credentials ────────────────────────────────────────────────────

    public function testCredentialsHasMcpOAuthValidateMethod(): void
    {
        $credentials = $this->client->beta()->vaults()->credentials();
        $this->assertInstanceOf(Credentials::class, $credentials);
        $this->assertTrue(method_exists($credentials, 'mcpOAuthValidate'));
    }

    // ── webhookKey on client ──────────────────────────────────────────────────

    public function testClientAcceptsWebhookKey(): void
    {
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: 'wk_test123');
        $this->assertSame('wk_test123', $client->getWebhookKey());
    }

    public function testClientWebhookKeyDefaultsToNull(): void
    {
        $client = new ClaudePhp(apiKey: 'sk-ant-test');
        $this->assertNull($client->getWebhookKey());
    }
}
