<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class OutboundCallRecipientResponseModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "id": "test-value",
        "phone_number": "test-value",
        "whatsapp_user_id": "test-value",
        "status": "pending",
        "created_at_unix": 1,
        "updated_at_unix": 1,
        "conversation_id": "test-value",
        "conversation_initiation_client_data": {
            "conversation_config_override": {
                "asr": {
                    "keywords": [
                        "test-value"
                    ]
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
            "tool_mock_config": {
                "mocking_strategy": "all",
                "fallback_strategy": "call_real_tool",
                "mocked_tool_names": [
                    "test-value"
                ]
            },
            "tool_mock_overrides": {
                "key": [
                    {
                        "mock_result": "test-value",
                        "is_error": true
                    }
                ]
            }
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\OutboundCallRecipientResponseModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
