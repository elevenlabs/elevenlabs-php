<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Settings\Requests;

use PHPUnit\Framework\TestCase;

class PatchConvAiSettingsRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "conversation_initiation_client_data_webhook": {
            "url": "test-value",
            "request_headers": {
                "key": "test-value"
            }
        },
        "webhooks": {
            "post_call_webhook_id": "test-value",
            "events": [
                "transcript"
            ],
            "transcript_format": "json",
            "include_envelope": true,
            "exclude_transcript": true,
            "lite_payload": true,
            "audio_as_url": true,
            "send_audio": true
        },
        "can_use_mcp_servers": true,
        "rag_retention_period_days": 30,
        "conversation_embedding_retention_days": 365,
        "default_livekit_stack": "standard",
        "user_memory": {
            "retention_days": 3650
        }
    }
    JSON;

    $instance = \ElevenLabs\Agents\Settings\Requests\PatchConvAiSettingsRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
