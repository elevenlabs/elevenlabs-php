<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Twilio\Requests;

use PHPUnit\Framework\TestCase;

class BodyHandleAnOutboundCallViaTwilioV1ConvaiTwilioOutboundCallPostTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "agent_id": "test-value",
        "agent_phone_number_id": "test-value",
        "to_number": "test-value",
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
            }
        },
        "call_recording_enabled": true,
        "telephony_call_config": {
            "ringing_timeout_secs": 1,
            "twilio_call_recording_enabled": true,
            "twilio_machine_detection": {
                "mode": "enable"
            }
        }
    }
    JSON;

    $instance = \ElevenLabs\Agents\Twilio\Requests\BodyHandleAnOutboundCallViaTwilioV1ConvaiTwilioOutboundCallPost::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
