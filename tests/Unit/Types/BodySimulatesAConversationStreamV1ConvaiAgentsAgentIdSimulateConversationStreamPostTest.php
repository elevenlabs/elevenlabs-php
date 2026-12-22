<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class BodySimulatesAConversationStreamV1ConvaiAgentsAgentIdSimulateConversationStreamPostTest
  extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "simulation_specification": {
            "simulated_user_config": {
                "first_message": "test-value",
                "language": "test-value",
                "hinglish_mode": true,
                "dynamic_variables": "test-value",
                "disable_first_message_interruptions": true,
                "max_conversation_duration_message": "test-value"
            },
            "tool_mock_config": {
                "key": {
                    "default_return_value": "test-value",
                    "default_is_error": true
                }
            },
            "partial_conversation_history": [
                {
                    "role": "user",
                    "message": "test-value",
                    "llm_override": "test-value",
                    "producing_llm": "test-value",
                    "time_in_call_secs": 1,
                    "interrupted": true,
                    "ignored_as_backchannel": true,
                    "platform_event": "user_turn_timeout",
                    "original_message": "test-value",
                    "source_medium": "audio",
                    "source_event_id": 1,
                    "used_static_kb_document_ids": [
                        "test-value"
                    ],
                    "user_identifier": "test-value",
                    "id": "test-value",
                    "created_at_unix_ms": 1
                }
            ],
            "dynamic_variables": {
                "key": "test-value"
            }
        },
        "extra_evaluation_criteria": [
            {
                "id": "test-value",
                "name": "test-value",
                "type": "prompt",
                "conversation_goal_prompt": "test-value",
                "use_knowledge_base": true,
                "scope": "conversation",
                "llm": "gpt-4o-mini",
                "scoring_mode": "binary",
                "max_score": 1,
                "score_instructions": "test-value"
            }
        ],
        "new_turns_limit": 100
    }
    JSON;

    $instance = \ElevenLabs\Types\BodySimulatesAConversationStreamV1ConvaiAgentsAgentIdSimulateConversationStreamPost::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
