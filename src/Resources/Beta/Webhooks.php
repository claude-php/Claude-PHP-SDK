<?php

declare(strict_types=1);

namespace ClaudePhp\Resources\Beta;

use ClaudePhp\Resources\Resource;

/**
 * Webhooks resource for verifying and parsing incoming webhook payloads.
 *
 * Mirrors Python src/anthropic/resources/beta/webhooks.py.
 */
class Webhooks extends Resource
{
    /**
     * Verify a webhook signature and return the parsed event payload.
     *
     * Uses HMAC-SHA256 verification via the standardwebhooks spec.
     * Pass the raw request body string, the HTTP headers map, and the
     * webhook signing key (from your Anthropic console or the client's
     * webhookKey option). Throws \RuntimeException on signature failure.
     *
     * @param string $payload Raw request body string
     * @param array<string, string> $headers HTTP headers from the incoming request
     * @param string|null $key Webhook signing key (base64-encoded secret). Falls back to client webhookKey.
     * @return array<string, mixed> Parsed webhook event
     */
    public function unwrap(string $payload, array $headers, ?string $key = null): array
    {
        $signingKey = $key ?? $this->client->getWebhookKey();

        if (null === $signingKey) {
            throw new \RuntimeException(
                'Cannot verify a webhook without a key. Pass it as $key or set webhookKey on the client.',
            );
        }

        $this->verifySignature($payload, $headers, $signingKey);

        $decoded = json_decode($payload, true);

        if (!is_array($decoded)) {
            throw new \RuntimeException('Webhook payload is not valid JSON.');
        }

        return $decoded;
    }

    /**
     * Verify a standardwebhooks HMAC-SHA256 signature.
     *
     * @param array<string, string> $headers
     */
    private function verifySignature(string $payload, array $headers, string $key): void
    {
        $normalizedHeaders = [];
        foreach ($headers as $name => $value) {
            $normalizedHeaders[strtolower($name)] = $value;
        }

        $msgId = $normalizedHeaders['webhook-id'] ?? null;
        $msgTimestamp = $normalizedHeaders['webhook-timestamp'] ?? null;
        $msgSignature = $normalizedHeaders['webhook-signature'] ?? null;

        if (null === $msgId || null === $msgTimestamp || null === $msgSignature) {
            throw new \RuntimeException('Missing required webhook headers (webhook-id, webhook-timestamp, webhook-signature).');
        }

        $ts = (int) $msgTimestamp;
        $now = time();
        if (abs($now - $ts) > 300) {
            throw new \RuntimeException('Webhook timestamp is too old or too far in the future.');
        }

        $toSign = "{$msgId}.{$msgTimestamp}.{$payload}";

        // The key is base64-encoded; decode it for HMAC
        $rawKey = base64_decode($key, true);
        if (false === $rawKey) {
            // Treat as raw key if not valid base64
            $rawKey = $key;
        }

        $expectedSig = 'v1,' . base64_encode(hash_hmac('sha256', $toSign, $rawKey, true));

        foreach (explode(' ', $msgSignature) as $sig) {
            if (hash_equals($expectedSig, $sig)) {
                return;
            }
        }

        throw new \RuntimeException('Webhook signature verification failed.');
    }
}
