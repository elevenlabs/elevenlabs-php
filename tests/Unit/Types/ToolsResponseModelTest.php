<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ToolsResponseModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "tools": [
            {
                "id": "test-value",
                "tool_config": {
                    "type": "webhook",
                    "name": "test-value",
                    "description": "test-value",
                    "response_timeout_secs": 5,
                    "disable_interruptions": true,
                    "interruption_mode": "allow",
                    "force_pre_tool_speech": true,
                    "pre_tool_speech": "auto",
                    "tool_call_sound": "typing",
                    "tool_call_sound_behavior": "auto",
                    "tool_error_handling_mode": "auto",
                    "execution_mode": "immediate",
                    "api_schema": {
                        "url": "test-value",
                        "method": "GET",
                        "content_type": "application/json",
                        "auth_resolved_params": [
                            "test-value"
                        ]
                    },
                    "follow_redirects": true,
                    "follow_redirects_allowed_domains": [
                        "test-value"
                    ]
                },
                "access_info": {
                    "is_creator": true,
                    "creator_name": "test-value",
                    "creator_email": "test-value",
                    "role": "admin",
                    "anonymous_access_level_override": "admin",
                    "access_source": "creator"
                },
                "usage_stats": {
                    "total_calls": 1,
                    "avg_latency_secs": 1
                },
                "response_mocks": [
                    {
                        "mock_result": "test-value",
                        "is_error": true
                    }
                ]
            }
        ],
        "next_cursor": "test-value",
        "has_more": true
    }
    JSON;

    $instance = \ElevenLabs\Types\ToolsResponseModel::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
