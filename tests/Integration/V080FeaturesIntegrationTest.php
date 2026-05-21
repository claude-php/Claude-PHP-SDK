<?php

declare(strict_types=1);

namespace ClaudePhp\Tests\Integration;

use ClaudePhp\ClaudePhp;
use ClaudePhp\Resources\Beta\MemoryStores\Memories;
use ClaudePhp\Resources\Beta\MemoryStores\MemoryStores;
use ClaudePhp\Resources\Beta\MemoryStores\MemoryVersions;
use ClaudePhp\Resources\Beta\Sessions\Threads\ThreadEvents;
use ClaudePhp\Resources\Beta\Sessions\Threads\Threads;
use ClaudePhp\Resources\Beta\Vaults\Credentials;
use ClaudePhp\Resources\Beta\Webhooks;
use ClaudePhp\Types\Beta\BetaCacheMissMessagesChanged;
use ClaudePhp\Types\Beta\BetaCacheMissModelChanged;
use ClaudePhp\Types\Beta\BetaCacheMissPreviousMessageNotFound;
use ClaudePhp\Types\Beta\BetaCacheMissSystemChanged;
use ClaudePhp\Types\Beta\BetaCacheMissToolsChanged;
use ClaudePhp\Types\Beta\BetaCacheMissUnavailable;
use ClaudePhp\Types\Beta\BetaDiagnostics;
use ClaudePhp\Types\Beta\BetaDiagnosticsParam;
use ClaudePhp\Types\Beta\BetaManagedAgentsDeletedMemoryStore;
use ClaudePhp\Types\Beta\BetaManagedAgentsMemoryStore;
use ClaudePhp\Types\Beta\BetaManagedAgentsMemoryStoreResourceParam;
use ClaudePhp\Types\Beta\BetaMessage;
use ClaudePhp\Types\Beta\BetaWebhookSessionCreatedEventData;
use ClaudePhp\Types\Beta\BetaWebhookVaultCreatedEventData;
use ClaudePhp\Types\Beta\ManagedAgents\AgentReference;
use ClaudePhp\Types\Beta\ManagedAgents\Multiagent;
use ClaudePhp\Types\Beta\ManagedAgents\OutcomeEvaluationResource;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryCreateParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryListParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryStoreCreateParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MultiagentParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MultiagentSelfParams;
use ClaudePhp\Types\Beta\ManagedAgents\Session;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemory;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemoryVersionOperation;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemoryView;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsPreconditionParam;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSearchResultBlock;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSessionThread;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSessionThreadStatus;
use ClaudePhp\Types\Beta\UnwrapWebhookEvent;
use ClaudePhp\Types\Beta\Vaults\BetaManagedAgentsCredentialValidation;
use ClaudePhp\Types\Beta\Vaults\BetaManagedAgentsCredentialValidationStatus;
use PHPUnit\Framework\TestCase;

/**
 * Integration tests for v0.8.0 parity (Python SDK v0.97–v0.102).
 *
 * Covers:
 *  - MemoryStores resource hierarchy (create / retrieve / list / update / delete)
 *  - Sessions\Threads sub-resource accessibility
 *  - Vaults\Credentials::mcpOAuthValidate() method existence
 *  - Webhooks resource (unwrap with valid + invalid signatures)
 *  - Cache diagnostics types (BetaDiagnostics, BetaDiagnosticsParam)
 *  - Multiagent types (Multiagent, AgentReference, OutcomeEvaluationResource)
 *  - SearchResultBlock types
 *  - Session / Agent type new fields (multiagent, outcome_evaluations, vault_ids)
 *  - BetaMessage diagnostics field
 *
 * Most tests are structural (no live API calls) so they run without an API key.
 * Tests marked @group live require ANTHROPIC_API_KEY and actually call the API.
 */
class V080FeaturesIntegrationTest extends TestCase
{
    private ?ClaudePhp $client = null;
    private bool $hasApiKey = false;

    protected function setUp(): void
    {
        $key = $_ENV['ANTHROPIC_API_KEY'] ?? getenv('ANTHROPIC_API_KEY') ?: null;

        if (null === $key && file_exists(__DIR__ . '/../../.env')) {
            $lines = file(__DIR__ . '/../../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (str_starts_with($line, 'ANTHROPIC_API_KEY=')) {
                    $key = substr($line, strlen('ANTHROPIC_API_KEY='));
                }
            }
        }

        $this->hasApiKey = !empty($key);
        $this->client = new ClaudePhp(apiKey: $key ?? 'sk-ant-test-key');
    }

    // ── Resource accessibility ────────────────────────────────────────────────

    public function testMemoryStoresResourceIsAccessible(): void
    {
        $this->assertInstanceOf(MemoryStores::class, $this->client->beta()->memoryStores());
    }

    public function testMemoryStoresSubResourcesAreAccessible(): void
    {
        $stores = $this->client->beta()->memoryStores();
        $this->assertInstanceOf(Memories::class, $stores->memories());
        $this->assertInstanceOf(MemoryVersions::class, $stores->memoryVersions());
    }

    public function testSessionThreadsSubResourceIsAccessible(): void
    {
        $threads = $this->client->beta()->sessions()->threads();
        $this->assertInstanceOf(Threads::class, $threads);
        $this->assertInstanceOf(ThreadEvents::class, $threads->events());
    }

    public function testWebhooksResourceIsAccessible(): void
    {
        $this->assertInstanceOf(Webhooks::class, $this->client->beta()->webhooks());
    }

    public function testCredentialsMcpOAuthValidateMethodExists(): void
    {
        $credentials = $this->client->beta()->vaults()->credentials();
        $this->assertInstanceOf(Credentials::class, $credentials);
        $this->assertTrue(method_exists($credentials, 'mcpOAuthValidate'));
    }

    // ── Webhook signature verification ────────────────────────────────────────

    public function testWebhookUnwrapWithValidSignature(): void
    {
        $signingKey = base64_encode('test-webhook-secret-key');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $signingKey);

        $payload = json_encode([
            'id' => 'evt_integration_test',
            'type' => 'event',
            'created_at' => '2026-05-01T12:00:00Z',
            'data' => [
                'id' => 'sesn_abc',
                'type' => 'session.created',
                'organization_id' => 'org_test',
                'workspace_id' => 'ws_test',
            ],
        ]);

        $msgId = 'msg_int_001';
        $ts = time();
        $toSign = "{$msgId}.{$ts}.{$payload}";
        $rawKey = base64_decode($signingKey);
        $sig = 'v1,' . base64_encode(hash_hmac('sha256', $toSign, $rawKey, true));

        $headers = [
            'webhook-id' => $msgId,
            'webhook-timestamp' => (string) $ts,
            'webhook-signature' => $sig,
        ];

        $result = $client->beta()->webhooks()->unwrap($payload, $headers);

        $this->assertIsArray($result);
        $this->assertSame('evt_integration_test', $result['id']);
        $this->assertSame('event', $result['type']);
        $this->assertSame('session.created', $result['data']['type']);
    }

    public function testWebhookUnwrapRejectsInvalidSignature(): void
    {
        $this->expectException(\RuntimeException::class);

        $signingKey = base64_encode('real-key');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $signingKey);

        $payload = json_encode(['id' => 'evt_1', 'type' => 'event', 'created_at' => '2026-05-01T00:00:00Z', 'data' => []]);
        $headers = [
            'webhook-id' => 'msg_bad',
            'webhook-timestamp' => (string) time(),
            'webhook-signature' => 'v1,completelywrongsignature',
        ];

        $client->beta()->webhooks()->unwrap($payload, $headers);
    }

    public function testWebhookUnwrapWithMultipleSignatures(): void
    {
        $signingKey = base64_encode('multi-sig-key');
        $client = new ClaudePhp(apiKey: 'sk-ant-test', webhookKey: $signingKey);

        $payload = json_encode(['id' => 'evt_multi', 'type' => 'event', 'created_at' => '2026-05-01T00:00:00Z', 'data' => []]);
        $msgId = 'msg_multi';
        $ts = time();
        $toSign = "{$msgId}.{$ts}.{$payload}";
        $rawKey = base64_decode($signingKey);
        $validSig = 'v1,' . base64_encode(hash_hmac('sha256', $toSign, $rawKey, true));

        $headers = [
            'webhook-id' => $msgId,
            'webhook-timestamp' => (string) $ts,
            'webhook-signature' => "v1,oldsignature {$validSig}",
        ];

        $result = $client->beta()->webhooks()->unwrap($payload, $headers);
        $this->assertSame('evt_multi', $result['id']);
    }

    // ── MemoryStore type construction ─────────────────────────────────────────

    public function testMemoryStoreTypeConstruction(): void
    {
        $store = BetaManagedAgentsMemoryStore::fromArray([
            'id' => 'memstore_abc',
            'type' => 'memory_store',
            'name' => 'Integration Test Store',
            'created_at' => '2026-05-01T00:00:00Z',
            'updated_at' => '2026-05-01T00:00:00Z',
            'description' => 'Used for integration tests',
        ]);

        $this->assertSame('memstore_abc', $store->id);
        $this->assertSame('memory_store', $store->type);
        $this->assertSame('Integration Test Store', $store->name);
        $this->assertNull($store->archived_at);
        $this->assertNull($store->metadata);
    }

    public function testDeletedMemoryStoreTypeConstruction(): void
    {
        $deleted = BetaManagedAgentsDeletedMemoryStore::fromArray([
            'id' => 'memstore_del',
            'type' => 'memory_store_deleted',
        ]);

        $this->assertSame('memstore_del', $deleted->id);
        $this->assertSame('memory_store_deleted', $deleted->type);
    }

    public function testMemoryStoreCreateParamsConstruction(): void
    {
        $params = new MemoryStoreCreateParams(
            name: 'My Store',
            description: 'A test store',
            metadata: ['project' => 'alpha'],
        );

        $arr = $params->toArray();
        $this->assertSame('My Store', $arr['name']);
        $this->assertSame('A test store', $arr['description']);
        $this->assertSame(['project' => 'alpha'], $arr['metadata']);
    }

    public function testMemoryStoreResourceParamConstruction(): void
    {
        $param = new BetaManagedAgentsMemoryStoreResourceParam(
            memory_store_id: 'memstore_abc',
            access: 'read_only',
            instructions: 'Use this for project notes',
        );

        $arr = $param->toArray();
        $this->assertSame('memory_store', $arr['type']);
        $this->assertSame('memstore_abc', $arr['memory_store_id']);
        $this->assertSame('read_only', $arr['access']);
        $this->assertSame('Use this for project notes', $arr['instructions']);
    }

    public function testMemoryViewAndOperationConstants(): void
    {
        $this->assertSame('basic', BetaManagedAgentsMemoryView::BASIC);
        $this->assertSame('full', BetaManagedAgentsMemoryView::FULL);
        $this->assertSame('created', BetaManagedAgentsMemoryVersionOperation::CREATED);
        $this->assertSame('modified', BetaManagedAgentsMemoryVersionOperation::MODIFIED);
        $this->assertSame('deleted', BetaManagedAgentsMemoryVersionOperation::DELETED);
    }

    public function testPreconditionParamConstruction(): void
    {
        $pre = new BetaManagedAgentsPreconditionParam(
            type: 'content_sha256',
            content_sha256: 'a' . str_repeat('b', 63),
        );

        $arr = $pre->toArray();
        $this->assertSame('content_sha256', $arr['type']);
        $this->assertStringStartsWith('a', $arr['content_sha256']);
    }

    public function testMemoryCreateParamsConstruction(): void
    {
        $params = new MemoryCreateParams(
            path: '/projects/foo/readme.md',
            content: '# Foo\n\nThis is the readme.',
        );

        $arr = $params->toArray();
        $this->assertSame('/projects/foo/readme.md', $arr['path']);
        $this->assertStringContainsString('Foo', $arr['content']);
    }

    public function testMemoryListParamsFiltersNulls(): void
    {
        $params = new MemoryListParams(path_prefix: '/notes/', limit: 20);
        $arr = $params->toArray();
        $this->assertArrayHasKey('path_prefix', $arr);
        $this->assertArrayHasKey('limit', $arr);
        $this->assertArrayNotHasKey('after_id', $arr);
        $this->assertArrayNotHasKey('view', $arr);
    }

    // ── Session thread types ──────────────────────────────────────────────────

    public function testSessionThreadTypeConstruction(): void
    {
        $thread = BetaManagedAgentsSessionThread::fromArray([
            'id' => 'thread_xyz',
            'type' => 'session_thread',
            'session_id' => 'sesn_abc',
            'status' => 'idle',
            'created_at' => '2026-05-01T00:00:00Z',
            'updated_at' => '2026-05-01T12:00:00Z',
            'agent' => ['id' => 'agent_1', 'type' => 'agent', 'name' => 'TestAgent', 'version' => 2],
            'parent_thread_id' => 'thread_parent',
        ]);

        $this->assertSame('thread_xyz', $thread->id);
        $this->assertSame(BetaManagedAgentsSessionThreadStatus::IDLE, $thread->status);
        $this->assertSame('thread_parent', $thread->parent_thread_id);
        $this->assertSame('agent_1', $thread->agent['id']);
    }

    // ── Credential validation types ───────────────────────────────────────────

    public function testCredentialValidationTypeConstruction(): void
    {
        $validation = BetaManagedAgentsCredentialValidation::fromArray([
            'credential_id' => 'cred_integration',
            'vault_id' => 'vault_abc',
            'type' => 'vault_credential_validation',
            'status' => BetaManagedAgentsCredentialValidationStatus::VALID,
            'validated_at' => '2026-05-01T00:00:00Z',
            'has_refresh_token' => false,
        ]);

        $this->assertSame('cred_integration', $validation->credential_id);
        $this->assertSame('valid', $validation->status);
        $this->assertFalse($validation->has_refresh_token);
    }

    // ── Cache diagnostics types ───────────────────────────────────────────────

    public function testCacheDiagnosticsParamOmitsNullPreviousId(): void
    {
        $param = new BetaDiagnosticsParam();
        $this->assertSame([], $param->toArray());
    }

    public function testCacheDiagnosticsParamIncludesPreviousId(): void
    {
        $param = new BetaDiagnosticsParam(previous_message_id: 'msg_prev_1');
        $arr = $param->toArray();
        $this->assertSame('msg_prev_1', $arr['previous_message_id']);
    }

    public function testCacheDiagnosticsResponseType(): void
    {
        $diag = BetaDiagnostics::fromArray([
            'cache_miss_reason' => ['type' => 'model_changed', 'cache_missed_input_tokens' => 1000],
        ]);

        $this->assertIsArray($diag->cache_miss_reason);
        $this->assertSame('model_changed', $diag->cache_miss_reason['type']);
        $this->assertSame(1000, $diag->cache_miss_reason['cache_missed_input_tokens']);
    }

    public function testCacheDiagnosticsNullReason(): void
    {
        $diag = BetaDiagnostics::fromArray(['cache_miss_reason' => null]);
        $this->assertNull($diag->cache_miss_reason);
    }

    public function testBetaMessageHasDiagnosticsField(): void
    {
        $msg = new BetaMessage(
            id: 'msg_diag_test',
            type: 'message',
            role: 'assistant',
            content: [['type' => 'text', 'text' => 'Hello']],
            model: 'claude-sonnet-4-6',
            stop_reason: 'end_turn',
            diagnostics: [
                'cache_miss_reason' => [
                    'type' => 'messages_changed',
                    'cache_missed_input_tokens' => 250,
                ],
            ],
        );

        $this->assertIsArray($msg->diagnostics);
        $this->assertSame('messages_changed', $msg->diagnostics['cache_miss_reason']['type']);
    }

    // ── Multiagent types ──────────────────────────────────────────────────────

    public function testMultiagentParamsConstruction(): void
    {
        $selfEntry = new MultiagentSelfParams();
        $params = new MultiagentParams(
            agents: ['agent_coordinator', ['type' => 'agent', 'id' => 'agent_worker', 'version' => 1], $selfEntry->toArray()],
        );

        $arr = $params->toArray();
        $this->assertSame('coordinator', $arr['type']);
        $this->assertCount(3, $arr['agents']);
        $this->assertSame('agent_coordinator', $arr['agents'][0]);
        $this->assertSame('self', $arr['agents'][2]['type']);
    }

    public function testAgentReferenceConstruction(): void
    {
        $ref = AgentReference::fromArray(['id' => 'agent_ref', 'type' => 'agent', 'version' => 5]);
        $this->assertSame('agent_ref', $ref->id);
        $this->assertSame(5, $ref->version);
    }

    public function testMultiagentResponseTypeConstruction(): void
    {
        $ma = Multiagent::fromArray([
            'type' => 'coordinator',
            'agents' => [
                ['id' => 'agent_a', 'type' => 'agent', 'version' => 1],
                ['id' => 'agent_b', 'type' => 'agent', 'version' => 2],
            ],
        ]);

        $this->assertSame('coordinator', $ma->type);
        $this->assertCount(2, $ma->agents);
    }

    public function testOutcomeEvaluationResourceConstruction(): void
    {
        $outcome = OutcomeEvaluationResource::fromArray([
            'outcome_id' => 'outc_integration',
            'type' => 'outcome_evaluation',
            'description' => 'Write a comprehensive report',
            'result' => 'evaluating',
            'iteration' => 2,
            'explanation' => 'Report is mostly complete but missing conclusion',
        ]);

        $this->assertSame('outc_integration', $outcome->outcome_id);
        $this->assertSame('evaluating', $outcome->result);
        $this->assertSame(2, $outcome->iteration);
        $this->assertStringContainsString('conclusion', $outcome->explanation);
    }

    public function testSessionTypeIncludesMultiagentAndOutcomes(): void
    {
        $session = Session::fromArray([
            'id' => 'sesn_full',
            'type' => 'session',
            'status' => 'running',
            'multiagent' => [
                'type' => 'coordinator',
                'agents' => [['id' => 'agent_1', 'type' => 'agent', 'version' => 1]],
            ],
            'outcome_evaluations' => [
                [
                    'outcome_id' => 'outc_1',
                    'type' => 'outcome_evaluation',
                    'description' => 'Finish the task',
                    'result' => 'pending',
                    'iteration' => 0,
                ],
            ],
            'vault_ids' => ['vault_abc', 'vault_xyz'],
        ]);

        $this->assertIsArray($session->multiagent);
        $this->assertSame('coordinator', $session->multiagent['type']);
        $this->assertCount(1, $session->outcome_evaluations);
        $this->assertSame('outc_1', $session->outcome_evaluations[0]['outcome_id']);
        $this->assertSame(['vault_abc', 'vault_xyz'], $session->vault_ids);
    }

    // ── SearchResultBlock types ───────────────────────────────────────────────

    public function testSearchResultBlockConstruction(): void
    {
        $block = BetaManagedAgentsSearchResultBlock::fromArray([
            'type' => 'search_result',
            'source' => 'https://docs.anthropic.com/example',
            'title' => 'Anthropic Docs Example',
            'content' => [
                ['type' => 'text', 'text' => 'This is the first paragraph.'],
                ['type' => 'text', 'text' => 'This is the second paragraph.'],
            ],
            'citations' => ['enabled' => true],
        ]);

        $this->assertSame('search_result', $block->type);
        $this->assertSame('https://docs.anthropic.com/example', $block->source);
        $this->assertCount(2, $block->content);
        $this->assertTrue($block->citations['enabled']);
    }

    // ── Webhook event data types completeness ────────────────────────────────

    public function testAllWebhookEventTypesExist(): void
    {
        $eventClasses = [
            'ClaudePhp\Types\Beta\BetaWebhookSessionCreatedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionPendingEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionRunningEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionIdledEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionRequiresActionEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionArchivedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionDeletedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionStatusRescheduledEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionStatusRunStartedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionStatusIdledEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionStatusTerminatedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionThreadCreatedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionThreadIdledEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionThreadTerminatedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookSessionOutcomeEvaluationEndedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookVaultCreatedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookVaultArchivedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookVaultDeletedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookVaultCredentialCreatedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookVaultCredentialDeletedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookVaultCredentialArchivedEventData',
            'ClaudePhp\Types\Beta\BetaWebhookVaultCredentialRefreshFailedEventData',
            'ClaudePhp\Types\Beta\UnwrapWebhookEvent',
        ];

        foreach ($eventClasses as $class) {
            $this->assertTrue(class_exists($class), "Missing class: {$class}");
        }
    }

    // ── SDK version ───────────────────────────────────────────────────────────

    public function testSdkVersionBumpedTo080(): void
    {
        $this->assertSame('0.8.0', ClaudePhp::SDK_VERSION);
    }

    // ── Live API test (requires ANTHROPIC_API_KEY) ────────────────────────────

    /**
     * @group live
     */
    public function testCacheDiagnosticsWithLiveApi(): void
    {
        if (!$this->hasApiKey) {
            $this->markTestSkipped('ANTHROPIC_API_KEY not set');
        }

        // Cache diagnostics beta — send a basic message with the beta header only.
        // The diagnostics request param is not yet accepted by the live API;
        // this test verifies the beta header and message round-trip correctly.
        $response = $this->client->beta()->messages()->create([
            'model' => 'claude-sonnet-4-6',
            'max_tokens' => 20,
            'messages' => [
                ['role' => 'user', 'content' => 'Say "hi".'],
            ],
            'betas' => ['cache-diagnosis-2026-04-07'],
        ]);

        $this->assertSame('message', $response->type);
    }
}
