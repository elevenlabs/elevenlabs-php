<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\OutboundCampaigns\Requests;

use PHPUnit\Framework\TestCase;

class SubmitCampaignRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "call_name": "test-value",
        "agent_id": "test-value",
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
        ],
        "scheduled_time_unix": 0,
        "timezone": "test-value",
        "branch_id": "test-value",
        "environment": "test-value",
        "target_concurrency_limit": 1,
        "idempotency_key": "test-value",
        "policy": {
            "timezone": "test-value",
            "retry": {
                "retry_delay_seconds": 1,
                "max_short_retries": 0,
                "max_total_calls": 1,
                "max_callbacks": 0,
                "max_redirects": 0,
                "interval_placement": "start",
                "rotate_step_seconds": 1,
                "max_consecutive_failures_per_number": 1
            },
            "calling_periods": [
                {
                    "weekdays": [
                        0
                    ],
                    "intervals": [
                        {
                            "start": "test-value",
                            "end": "test-value"
                        }
                    ]
                }
            ],
            "date_overrides": [
                {
                    "start_date": "test-value",
                    "end_date": "test-value",
                    "name": "test-value"
                }
            ],
            "data_collection": {
                "callback_time": "test-value",
                "redirect_phone_number": "test-value",
                "stop": "test-value",
                "mappings": {
                    "key": "test-value"
                }
            },
            "followup_context": {
                "call_type": true,
                "previous_conversation_id": true,
                "previous_summary": true,
                "previous_transcript": true
            }
        },
        "variant": "simple",
        "channel_config": {
            "channel": "phone",
            "agent_phone_number_id": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Agents\OutboundCampaigns\Requests\SubmitCampaignRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
