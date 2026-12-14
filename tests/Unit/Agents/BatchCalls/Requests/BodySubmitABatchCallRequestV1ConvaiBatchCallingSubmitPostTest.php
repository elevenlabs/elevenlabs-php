<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\BatchCalls\Requests;

use PHPUnit\Framework\TestCase;

class BodySubmitABatchCallRequestV1ConvaiBatchCallingSubmitPostTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "call_name": "test-value",
        "agent_id": "test-value",
        "recipients": [
            {
                "id": "test-value",
                "phone_number": "test-value",
                "whatsapp_user_id": "test-value",
                "conversation_initiation_client_data": {
                    "custom_llm_extra_body": {
                        "key": "test-value"
                    },
                    "user_id": "test-value",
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
                    }
                }
            }
        ],
        "scheduled_time_unix": 1,
        "agent_phone_number_id": "test-value",
        "whatsapp_params": {
            "whatsapp_phone_number_id": "test-value",
            "whatsapp_call_permission_request_template_name": "test-value",
            "whatsapp_call_permission_request_template_language_code": "test-value"
        },
        "timezone": "test-value",
        "branch_id": "test-value",
        "environment": "test-value",
        "telephony_call_config": {
            "ringing_timeout_secs": 1,
            "twilio_call_recording_enabled": true,
            "twilio_machine_detection": {
                "mode": "enable"
            }
        },
        "target_concurrency_limit": 1
    }
    JSON;

    $instance = \ElevenLabs\Agents\BatchCalls\Requests\BodySubmitABatchCallRequestV1ConvaiBatchCallingSubmitPost::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
