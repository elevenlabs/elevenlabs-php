<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ConversationInitiationClientDataTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "conversation_config_override": {
            "asr": {
                "keywords": [
                    "test-value"
                ]
            },
            "turn": {
                "noisy_environment_message": "test-value"
            },
            "tts": {
                "model_id": "eleven_turbo_v2",
                "voice_id": "test-value",
                "stability": 1,
                "speed": 1,
                "similarity_boost": 1,
                "clone_strength": 1,
                "gain_db": 1
            },
            "conversation": {
                "text_only": true,
                "max_duration_seconds": 1
            },
            "agent": {
                "first_message": "test-value",
                "language": "test-value",
                "max_conversation_duration_message": "test-value"
            }
        },
        "custom_llm_extra_body": {
            "key": "test-value"
        },
        "user_id": "test-value",
        "source_info": {
            "source": "unknown",
            "version": "test-value"
        },
        "branch_id": "test-value",
        "environment": "test-value",
        "starting_workflow_node_id": "test-value",
        "procedure_ids": [
            "test-value"
        ],
        "start_procedure_ids": [
            "test-value"
        ],
        "dynamic_variables": {
            "key": "test-value"
        },
        "type": "conversation_initiation_client_data"
    }
    JSON;

    $instance = \ElevenLabs\Types\ConversationInitiationClientData::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
