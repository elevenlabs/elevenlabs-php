<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerWorkspacesUsageResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "start_unix": 1,
        "end_unix": 1,
        "workspaces": [
            {
                "channels": [
                    {
                        "channel": "phone",
                        "quantity": 1
                    }
                ],
                "llm_tokens": [
                    {
                        "charge_type": "llm_input_tokens",
                        "model": "gpt-4o-mini",
                        "quantity": 1
                    }
                ],
                "workspace_id": "test-value",
                "business_name": "test-value",
                "metadata": {
                    "key": "test-value"
                },
                "phone_numbers": [
                    "test-value"
                ],
                "receptionists": [
                    {
                        "channels": [
                            {
                                "channel": "phone",
                                "quantity": 1
                            }
                        ],
                        "llm_tokens": [
                            {
                                "charge_type": "llm_input_tokens",
                                "model": "gpt-4o-mini",
                                "quantity": 1
                            }
                        ],
                        "agent_id": "test-value"
                    }
                ]
            }
        ],
        "next_cursor": "test-value",
        "has_more": true
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerWorkspacesUsageResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
