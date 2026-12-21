<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Whatsapp\Requests;

use PHPUnit\Framework\TestCase;

class BodyMakeAnOutboundCallViaWhatsAppV1ConvaiWhatsappOutboundCallPostTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "whatsapp_phone_number_id": "test-value",
        "whatsapp_user_id": "test-value",
        "whatsapp_call_permission_request_template_name": "test-value",
        "whatsapp_call_permission_request_template_language_code": "test-value",
        "agent_id": "test-value",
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
        }
    }
    JSON;

    $instance = \ElevenLabs\Agents\Whatsapp\Requests\BodyMakeAnOutboundCallViaWhatsAppV1ConvaiWhatsappOutboundCallPost::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
