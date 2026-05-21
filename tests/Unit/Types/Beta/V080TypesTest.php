<?php

declare(strict_types=1);

namespace ClaudePhp\Tests\Unit\Types\Beta;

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
use ClaudePhp\Types\Beta\BetaWebhookSessionOutcomeEvaluationEndedEventData;
use ClaudePhp\Types\Beta\BetaWebhookSessionStatusRescheduledEventData;
use ClaudePhp\Types\Beta\BetaWebhookSessionThreadCreatedEventData;
use ClaudePhp\Types\Beta\BetaWebhookVaultCreatedEventData;
use ClaudePhp\Types\Beta\BetaWebhookVaultCredentialRefreshFailedEventData;
use ClaudePhp\Types\Beta\ManagedAgents\AgentReference;
use ClaudePhp\Types\Beta\ManagedAgents\Multiagent;
use ClaudePhp\Types\Beta\ManagedAgents\OutcomeEvaluationResource;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryCreateParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryListParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryStoreCreateParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryStoreListParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MemoryVersionListParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MultiagentParams;
use ClaudePhp\Types\Beta\ManagedAgents\Params\MultiagentSelfParams;
use ClaudePhp\Types\Beta\ManagedAgents\Session;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemory;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemoryPrefix;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemoryVersion;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemoryVersionOperation;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsMemoryView;
use ClaudePhp\Types\Beta\MemoryStores\BetaManagedAgentsPreconditionParam;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSearchResultBlock;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSearchResultCitations;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSearchResultContent;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSessionThread;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSessionThreadStats;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSessionThreadStatus;
use ClaudePhp\Types\Beta\Sessions\BetaManagedAgentsSessionThreadUsage;
use ClaudePhp\Types\Beta\UnwrapWebhookEvent;
use ClaudePhp\Types\Beta\Vaults\BetaManagedAgentsCredentialValidation;
use ClaudePhp\Types\Beta\Vaults\BetaManagedAgentsCredentialValidationStatus;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for v0.8.0 parity types.
 */
class V080TypesTest extends TestCase
{
    // ── MemoryStore types ─────────────────────────────────────────────────────

    public function testBetaManagedAgentsMemoryStoreFromArray(): void
    {
        $store = BetaManagedAgentsMemoryStore::fromArray([
            'id' => 'memstore_123',
            'type' => 'memory_store',
            'name' => 'My Store',
            'created_at' => '2026-05-01T00:00:00Z',
            'updated_at' => '2026-05-02T00:00:00Z',
            'description' => 'Test store',
        ]);

        $this->assertSame('memstore_123', $store->id);
        $this->assertSame('memory_store', $store->type);
        $this->assertSame('My Store', $store->name);
        $this->assertSame('Test store', $store->description);
        $this->assertNull($store->archived_at);
    }

    public function testBetaManagedAgentsDeletedMemoryStoreFromArray(): void
    {
        $deleted = BetaManagedAgentsDeletedMemoryStore::fromArray([
            'id' => 'memstore_del',
            'type' => 'memory_store_deleted',
        ]);

        $this->assertSame('memstore_del', $deleted->id);
        $this->assertSame('memory_store_deleted', $deleted->type);
    }

    public function testBetaManagedAgentsMemoryFromArray(): void
    {
        $memory = BetaManagedAgentsMemory::fromArray([
            'id' => 'mem_abc',
            'type' => 'memory',
            'memory_store_id' => 'memstore_xyz',
            'memory_version_id' => 'memver_1',
            'path' => '/notes/today.md',
            'content_sha256' => 'abc123',
            'content_size_bytes' => 42,
            'created_at' => '2026-05-01T00:00:00Z',
            'updated_at' => '2026-05-01T00:00:00Z',
            'content' => 'Hello world',
        ]);

        $this->assertSame('mem_abc', $memory->id);
        $this->assertSame('/notes/today.md', $memory->path);
        $this->assertSame('Hello world', $memory->content);
    }

    public function testBetaManagedAgentsMemoryPrefixFromArray(): void
    {
        $prefix = BetaManagedAgentsMemoryPrefix::fromArray([
            'type' => 'memory_prefix',
            'path' => '/notes/',
        ]);

        $this->assertSame('memory_prefix', $prefix->type);
        $this->assertSame('/notes/', $prefix->path);
    }

    public function testBetaManagedAgentsMemoryVersionFromArray(): void
    {
        $version = BetaManagedAgentsMemoryVersion::fromArray([
            'id' => 'memver_1',
            'type' => 'memory_version',
            'memory_id' => 'mem_abc',
            'memory_store_id' => 'memstore_xyz',
            'operation' => 'created',
            'created_at' => '2026-05-01T00:00:00Z',
            'content' => 'Initial content',
        ]);

        $this->assertSame('memver_1', $version->id);
        $this->assertSame('created', $version->operation);
        $this->assertSame('Initial content', $version->content);
    }

    public function testMemoryVersionOperationConstants(): void
    {
        $this->assertSame('created', BetaManagedAgentsMemoryVersionOperation::CREATED);
        $this->assertSame('modified', BetaManagedAgentsMemoryVersionOperation::MODIFIED);
        $this->assertSame('deleted', BetaManagedAgentsMemoryVersionOperation::DELETED);
    }

    public function testMemoryViewConstants(): void
    {
        $this->assertSame('basic', BetaManagedAgentsMemoryView::BASIC);
        $this->assertSame('full', BetaManagedAgentsMemoryView::FULL);
    }

    public function testBetaManagedAgentsPreconditionParam(): void
    {
        $pre = new BetaManagedAgentsPreconditionParam(type: 'content_sha256', content_sha256: 'abc123');
        $arr = $pre->toArray();
        $this->assertSame('content_sha256', $arr['type']);
        $this->assertSame('abc123', $arr['content_sha256']);
    }

    public function testBetaManagedAgentsMemoryStoreResourceParam(): void
    {
        $param = new BetaManagedAgentsMemoryStoreResourceParam(
            memory_store_id: 'memstore_abc',
            access: 'read_write',
        );
        $arr = $param->toArray();
        $this->assertSame('memstore_abc', $arr['memory_store_id']);
        $this->assertSame('memory_store', $arr['type']);
        $this->assertSame('read_write', $arr['access']);
    }

    // ── MemoryStore params ────────────────────────────────────────────────────

    public function testMemoryStoreCreateParamsToArray(): void
    {
        $params = new MemoryStoreCreateParams(name: 'Docs', description: 'Project docs');
        $arr = $params->toArray();
        $this->assertSame('Docs', $arr['name']);
        $this->assertSame('Project docs', $arr['description']);
    }

    public function testMemoryStoreListParamsToArray(): void
    {
        $params = new MemoryStoreListParams(limit: 10, after_id: 'cursor_abc');
        $arr = $params->toArray();
        $this->assertSame(10, $arr['limit']);
        $this->assertSame('cursor_abc', $arr['after_id']);
    }

    public function testMemoryCreateParamsToArray(): void
    {
        $params = new MemoryCreateParams(path: '/notes/todo.md', content: 'Buy milk');
        $arr = $params->toArray();
        $this->assertSame('/notes/todo.md', $arr['path']);
        $this->assertSame('Buy milk', $arr['content']);
    }

    public function testMemoryListParamsToArray(): void
    {
        $params = new MemoryListParams(path_prefix: '/notes/', view: 'full', depth: 1);
        $arr = $params->toArray();
        $this->assertSame('/notes/', $arr['path_prefix']);
        $this->assertSame('full', $arr['view']);
        $this->assertSame(1, $arr['depth']);
    }

    public function testMemoryVersionListParamsToArray(): void
    {
        $params = new MemoryVersionListParams(memory_id: 'mem_123', limit: 5);
        $arr = $params->toArray();
        $this->assertSame('mem_123', $arr['memory_id']);
        $this->assertSame(5, $arr['limit']);
    }

    // ── Webhook event types ───────────────────────────────────────────────────

    public function testBetaWebhookSessionCreatedEventData(): void
    {
        $event = BetaWebhookSessionCreatedEventData::fromArray([
            'id' => 'sesn_123',
            'type' => 'session.created',
            'organization_id' => 'org_abc',
            'workspace_id' => 'ws_xyz',
        ]);
        $this->assertSame('sesn_123', $event->id);
        $this->assertSame('session.created', $event->type);
        $this->assertSame('org_abc', $event->organization_id);
    }

    public function testBetaWebhookVaultCreatedEventData(): void
    {
        $event = BetaWebhookVaultCreatedEventData::fromArray([
            'id' => 'vault_123',
            'type' => 'vault.created',
            'organization_id' => 'org_abc',
            'workspace_id' => 'ws_xyz',
        ]);
        $this->assertSame('vault.created', $event->type);
    }

    public function testBetaWebhookSessionStatusRescheduledEventData(): void
    {
        $event = BetaWebhookSessionStatusRescheduledEventData::fromArray([
            'id' => 'sesn_123',
            'type' => 'session_status.rescheduled',
            'organization_id' => 'org_abc',
            'workspace_id' => 'ws_xyz',
        ]);
        $this->assertSame('session_status.rescheduled', $event->type);
    }

    public function testBetaWebhookSessionThreadCreatedEventData(): void
    {
        $event = BetaWebhookSessionThreadCreatedEventData::fromArray([
            'id' => 'thread_123',
            'type' => 'session_thread.created',
            'organization_id' => 'org_abc',
            'workspace_id' => 'ws_xyz',
        ]);
        $this->assertSame('session_thread.created', $event->type);
    }

    public function testBetaWebhookSessionOutcomeEvaluationEndedEventData(): void
    {
        $event = BetaWebhookSessionOutcomeEvaluationEndedEventData::fromArray([
            'id' => 'sesn_123',
            'type' => 'session.outcome_evaluation_ended',
            'organization_id' => 'org_abc',
            'workspace_id' => 'ws_xyz',
        ]);
        $this->assertSame('session.outcome_evaluation_ended', $event->type);
    }

    public function testBetaWebhookVaultCredentialRefreshFailedEventData(): void
    {
        $event = BetaWebhookVaultCredentialRefreshFailedEventData::fromArray([
            'id' => 'cred_123',
            'type' => 'vault_credential.refresh_failed',
            'organization_id' => 'org_abc',
            'workspace_id' => 'ws_xyz',
        ]);
        $this->assertSame('vault_credential.refresh_failed', $event->type);
    }

    public function testUnwrapWebhookEventFromArray(): void
    {
        $event = UnwrapWebhookEvent::fromArray([
            'id' => 'evt_abc',
            'type' => 'event',
            'created_at' => '2026-05-01T00:00:00Z',
            'data' => ['type' => 'session.created', 'id' => 'sesn_123'],
        ]);
        $this->assertSame('evt_abc', $event->id);
        $this->assertSame('event', $event->type);
        $this->assertSame('session.created', $event->data['type']);
    }

    // ── Session thread types ──────────────────────────────────────────────────

    public function testBetaManagedAgentsSessionThreadFromArray(): void
    {
        $thread = BetaManagedAgentsSessionThread::fromArray([
            'id' => 'thread_abc',
            'type' => 'session_thread',
            'session_id' => 'sesn_xyz',
            'status' => 'running',
            'created_at' => '2026-05-01T00:00:00Z',
            'updated_at' => '2026-05-01T00:00:00Z',
            'agent' => ['id' => 'agent_1', 'type' => 'agent'],
        ]);

        $this->assertSame('thread_abc', $thread->id);
        $this->assertSame('running', $thread->status);
        $this->assertSame('sesn_xyz', $thread->session_id);
        $this->assertNull($thread->parent_thread_id);
    }

    public function testBetaManagedAgentsSessionThreadStatusConstants(): void
    {
        $this->assertSame('running', BetaManagedAgentsSessionThreadStatus::RUNNING);
        $this->assertSame('idle', BetaManagedAgentsSessionThreadStatus::IDLE);
        $this->assertSame('rescheduling', BetaManagedAgentsSessionThreadStatus::RESCHEDULING);
        $this->assertSame('terminated', BetaManagedAgentsSessionThreadStatus::TERMINATED);
    }

    public function testBetaManagedAgentsSessionThreadStatsFromArray(): void
    {
        $stats = BetaManagedAgentsSessionThreadStats::fromArray([
            'active_seconds' => 12.5,
            'duration_seconds' => 30.0,
            'startup_seconds' => 1.2,
        ]);

        $this->assertEqualsWithDelta(12.5, $stats->active_seconds, 0.001);
        $this->assertEqualsWithDelta(30.0, $stats->duration_seconds, 0.001);
    }

    public function testBetaManagedAgentsSessionThreadUsageFromArray(): void
    {
        $usage = BetaManagedAgentsSessionThreadUsage::fromArray([
            'input_tokens' => 100,
            'output_tokens' => 200,
            'cache_read_input_tokens' => 50,
        ]);

        $this->assertSame(100, $usage->input_tokens);
        $this->assertSame(200, $usage->output_tokens);
        $this->assertSame(50, $usage->cache_read_input_tokens);
    }

    // ── Credential validation types ───────────────────────────────────────────

    public function testBetaManagedAgentsCredentialValidationFromArray(): void
    {
        $validation = BetaManagedAgentsCredentialValidation::fromArray([
            'credential_id' => 'cred_abc',
            'vault_id' => 'vault_xyz',
            'type' => 'vault_credential_validation',
            'status' => 'valid',
            'validated_at' => '2026-05-01T00:00:00Z',
            'has_refresh_token' => true,
        ]);

        $this->assertSame('cred_abc', $validation->credential_id);
        $this->assertSame('valid', $validation->status);
        $this->assertTrue($validation->has_refresh_token);
    }

    public function testBetaManagedAgentsCredentialValidationStatusConstants(): void
    {
        $this->assertSame('valid', BetaManagedAgentsCredentialValidationStatus::VALID);
        $this->assertSame('invalid', BetaManagedAgentsCredentialValidationStatus::INVALID);
        $this->assertSame('unknown', BetaManagedAgentsCredentialValidationStatus::UNKNOWN);
    }

    // ── Cache diagnostics ─────────────────────────────────────────────────────

    public function testBetaCacheMissVariants(): void
    {
        $model = BetaCacheMissModelChanged::fromArray(['type' => 'model_changed', 'cache_missed_input_tokens' => 500]);
        $this->assertSame('model_changed', $model->type);
        $this->assertSame(500, $model->cache_missed_input_tokens);

        $sys = BetaCacheMissSystemChanged::fromArray(['type' => 'system_changed', 'cache_missed_input_tokens' => 100]);
        $this->assertSame('system_changed', $sys->type);

        $tools = BetaCacheMissToolsChanged::fromArray(['type' => 'tools_changed', 'cache_missed_input_tokens' => 200]);
        $this->assertSame('tools_changed', $tools->type);

        $msgs = BetaCacheMissMessagesChanged::fromArray(['type' => 'messages_changed', 'cache_missed_input_tokens' => 300]);
        $this->assertSame('messages_changed', $msgs->type);

        $prev = BetaCacheMissPreviousMessageNotFound::fromArray(['type' => 'previous_message_not_found']);
        $this->assertSame('previous_message_not_found', $prev->type);

        $unavail = BetaCacheMissUnavailable::fromArray(['type' => 'unavailable']);
        $this->assertSame('unavailable', $unavail->type);
    }

    public function testBetaDiagnosticsFromArray(): void
    {
        $diag = BetaDiagnostics::fromArray([
            'cache_miss_reason' => ['type' => 'model_changed', 'cache_missed_input_tokens' => 50],
        ]);
        $this->assertIsArray($diag->cache_miss_reason);
        $this->assertSame('model_changed', $diag->cache_miss_reason['type']);
    }

    public function testBetaDiagnosticsParamToArray(): void
    {
        $param = new BetaDiagnosticsParam(previous_message_id: 'msg_abc123');
        $arr = $param->toArray();
        $this->assertSame('msg_abc123', $arr['previous_message_id']);
    }

    public function testBetaDiagnosticsParamOmitsNullFields(): void
    {
        $param = new BetaDiagnosticsParam();
        $this->assertSame([], $param->toArray());
    }

    // ── BetaMessage with diagnostics ──────────────────────────────────────────

    public function testBetaMessageAcceptsDiagnosticsField(): void
    {
        $msg = new BetaMessage(
            id: 'msg_1',
            type: 'message',
            role: 'assistant',
            content: [],
            model: 'claude-sonnet-4-6',
            stop_reason: 'end_turn',
            diagnostics: ['cache_miss_reason' => null],
        );
        $this->assertIsArray($msg->diagnostics);
        $this->assertNull($msg->diagnostics['cache_miss_reason']);
    }

    // ── Multiagent types ──────────────────────────────────────────────────────

    public function testAgentReferenceFromArray(): void
    {
        $ref = AgentReference::fromArray(['id' => 'agent_abc', 'type' => 'agent', 'version' => 3]);
        $this->assertSame('agent_abc', $ref->id);
        $this->assertSame(3, $ref->version);
    }

    public function testMultiagentFromArray(): void
    {
        $ma = Multiagent::fromArray([
            'type' => 'coordinator',
            'agents' => [['id' => 'agent_a', 'type' => 'agent', 'version' => 1]],
        ]);
        $this->assertSame('coordinator', $ma->type);
        $this->assertCount(1, $ma->agents);
    }

    public function testOutcomeEvaluationResourceFromArray(): void
    {
        $outcome = OutcomeEvaluationResource::fromArray([
            'outcome_id' => 'outc_abc',
            'type' => 'outcome_evaluation',
            'description' => 'Write a poem',
            'result' => 'running',
            'iteration' => 0,
        ]);
        $this->assertSame('outc_abc', $outcome->outcome_id);
        $this->assertSame('running', $outcome->result);
    }

    public function testMultiagentParamsToArray(): void
    {
        $params = new MultiagentParams(
            agents: ['agent_123', ['type' => 'self']],
        );
        $arr = $params->toArray();
        $this->assertSame('coordinator', $arr['type']);
        $this->assertCount(2, $arr['agents']);
    }

    public function testMultiagentSelfParamsToArray(): void
    {
        $self = new MultiagentSelfParams();
        $this->assertSame(['type' => 'self'], $self->toArray());
    }

    // ── Session type new fields ────────────────────────────────────────────────

    public function testSessionFromArrayIncludesNewFields(): void
    {
        $session = Session::fromArray([
            'id' => 'sesn_abc',
            'type' => 'session',
            'status' => 'running',
            'multiagent' => ['type' => 'coordinator', 'agents' => []],
            'outcome_evaluations' => [['outcome_id' => 'outc_1', 'result' => 'pending']],
            'vault_ids' => ['vault_1', 'vault_2'],
        ]);

        $this->assertIsArray($session->multiagent);
        $this->assertSame('coordinator', $session->multiagent['type']);
        $this->assertCount(1, $session->outcome_evaluations);
        $this->assertSame(['vault_1', 'vault_2'], $session->vault_ids);
    }

    // ── Search result block types ─────────────────────────────────────────────

    public function testBetaManagedAgentsSearchResultBlockFromArray(): void
    {
        $block = BetaManagedAgentsSearchResultBlock::fromArray([
            'type' => 'search_result',
            'source' => 'https://example.com',
            'title' => 'Example Page',
            'content' => [['type' => 'text', 'text' => 'Some text']],
            'citations' => ['enabled' => true],
        ]);

        $this->assertSame('search_result', $block->type);
        $this->assertSame('https://example.com', $block->source);
        $this->assertSame('Example Page', $block->title);
        $this->assertCount(1, $block->content);
    }

    public function testBetaManagedAgentsSearchResultContentFromArray(): void
    {
        $content = BetaManagedAgentsSearchResultContent::fromArray(['type' => 'text', 'text' => 'Hello']);
        $this->assertSame('text', $content->type);
        $this->assertSame('Hello', $content->text);
    }

    public function testBetaManagedAgentsSearchResultCitationsFromArray(): void
    {
        $citations = BetaManagedAgentsSearchResultCitations::fromArray(['enabled' => true]);
        $this->assertTrue($citations->enabled);
    }
}
