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
                    "name": "test-value",
                    "description": "test-value",
                    "response_timeout_secs": 5,
                    "disable_interruptions": true,
                    "force_pre_tool_speech": true,
                    "api_schema": {
                        "url": "test-value",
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
                    "role": "admin"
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
