<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionConversationTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "conversation_id": "test-value",
        "workspace_id": "test-value",
        "agent_id": "test-value",
        "channel": "phone",
        "direction": "inbound",
        "call_sid": "test-value",
        "status": "initiated",
        "start_time_unix_secs": 1,
        "call_duration_secs": 1,
        "usage": {
            "channels": [
                {
                    "channel": "phone",
                    "quantity": 1
                }
            ],
            "llm_tokens": [
                {
                    "charge_type": "llm_input_tokens",
                    "model": "gpt-4o-mini",
                    "quantity": 1
                }
            ],
            "state": "within_allowance"
        },
        "analysis": {
            "title": "test-value",
            "summary": "test-value",
            "intent": "test-value",
            "priority": "emergency",
            "is_spam": true
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionConversation::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
