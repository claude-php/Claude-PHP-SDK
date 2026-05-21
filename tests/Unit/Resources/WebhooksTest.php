<?php

declare(strict_types=1);

namespace ClaudePhp\Tests\Unit\Resources;

use ClaudePhp\ClaudePhp;
use ClaudePhp\Resources\Beta\Webhooks;
use PHPUnit\Framework\TestCase;

class WebhooksTest extends TestCase
{
    private function makeSignedPayload(string $payload, string $key, string $msgId, int $ts): array
    {
        $toSign = "{$msgId}.{$ts}.{$payload}";
        $rawKey = base64_decode($key, true) ?: $key;
        $sig = 'v1,' . base64_encode(hash_hmac('sha256', $toSign, $rawKey, true));

        return [
            'webhook-id' => $msgId,
            'webhook-timestamp' => (string) $ts,
            'webhook-signature' => $sig,
        ];
    }

    public function testUnwrapReturnsDecodedPayload(): void
    {
        $key = base64_encode('supersecret');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $key);
        $webhooks = $client->beta()->webhooks();

        $payload = json_encode(['id' => 'evt_1', 'type' => 'event', 'created_at' => '2026-05-01T00:00:00Z', 'data' => ['type' => 'session.created', 'id' => 'sesn_1', 'organization_id' => 'org_1', 'workspace_id' => 'ws_1']]);
        $headers = $this->makeSignedPayload($payload, $key, 'msg_001', time());

        $result = $webhooks->unwrap($payload, $headers);
        $this->assertSame('evt_1', $result['id']);
        $this->assertSame('event', $result['type']);
    }

    public function testUnwrapUsesExplicitKeyOverClientKey(): void
    {
        $clientKey = base64_encode('clientkey');
        $explicitKey = base64_encode('explicitkey');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $clientKey);
        $webhooks = $client->beta()->webhooks();

        $payload = json_encode(['id' => 'evt_2', 'type' => 'event', 'created_at' => '2026-05-01T00:00:00Z', 'data' => []]);
        $headers = $this->makeSignedPayload($payload, $explicitKey, 'msg_002', time());

        $result = $webhooks->unwrap($payload, $headers, $explicitKey);
        $this->assertSame('evt_2', $result['id']);
    }

    public function testUnwrapThrowsWhenNoKey(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/key/i');

        $client = new ClaudePhp(apiKey: 'sk-ant-test');
        $webhooks = $client->beta()->webhooks();
        $webhooks->unwrap('{}', ['webhook-id' => 'x', 'webhook-timestamp' => (string) time(), 'webhook-signature' => 'v1,bad']);
    }

    public function testUnwrapThrowsOnBadSignature(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/signature/i');

        $key = base64_encode('correctkey');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $key);
        $webhooks = $client->beta()->webhooks();

        $payload = json_encode(['id' => 'evt_3', 'type' => 'event', 'created_at' => '2026-05-01T00:00:00Z', 'data' => []]);
        $headers = [
            'webhook-id' => 'msg_003',
            'webhook-timestamp' => (string) time(),
            'webhook-signature' => 'v1,invalidsignature',
        ];

        $webhooks->unwrap($payload, $headers);
    }

    public function testUnwrapThrowsOnMissingHeaders(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/headers/i');

        $key = base64_encode('somekey');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $key);
        $webhooks = $client->beta()->webhooks();

        $webhooks->unwrap('{}', []);
    }

    public function testUnwrapThrowsOnStaleTimestamp(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/timestamp/i');

        $key = base64_encode('somekey');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $key);
        $webhooks = $client->beta()->webhooks();

        $payload = '{}';
        $staleTs = time() - 600;
        $headers = $this->makeSignedPayload($payload, $key, 'msg_004', $staleTs);

        $webhooks->unwrap($payload, $headers);
    }

    public function testWebhooksIsAccessibleFromBeta(): void
    {
        $client = new ClaudePhp(apiKey: 'sk-ant-test');
        $this->assertInstanceOf(Webhooks::class, $client->beta()->webhooks());
    }
}
