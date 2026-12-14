<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class McpServersResponseModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "mcp_servers": [
            {
                "id": "test-value",
                "config": {
                    "url": "test-value",
                    "name": "test-value",
                    "description": "test-value",
                    "force_pre_tool_speech": true,
                    "disable_interruptions": true,
                    "response_timeout_secs": 5,
                    "disable_compression": true
                },
                "access_info": {
                    "is_creator": true,
                    "creator_name": "test-value",
                    "creator_email": "test-value",
                    "role": "admin"
                },
                "dependent_agents": [
                    {
                        "referenced_resource_ids": [
                            "test-value"
                        ],
                        "id": "test-value",
                        "name": "test-value",
                        "created_at_unix_secs": 1,
                        "access_level": "admin"
                    }
                ],
                "metadata": {
                    "created_at": 1,
                    "owner_user_id": "test-value"
                }
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\McpServersResponseModel::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
