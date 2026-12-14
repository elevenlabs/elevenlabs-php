<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\OutboundCampaigns\Leads\Requests;

use PHPUnit\Framework\TestCase;

class AddLeadsRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "recipients": [
            {
                "phone_number": "test-value",
                "phone_numbers": [
                    "test-value"
                ],
                "whatsapp_user_id": "test-value",
                "id": "test-value",
                "timezone_override": "test-value",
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
        ]
    }
    JSON;

    $instance = \ElevenLabs\Agents\OutboundCampaigns\Leads\Requests\AddLeadsRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
