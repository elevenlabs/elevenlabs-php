<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class SubagentConfigInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "agents": [
            {
                "execution_mode": "immediate",
                "timeout_secs": 10,
                "agent_id": "test-value",
                "branch_id": "test-value",
                "description": "test-value",
                "parameters": {
                    "property_kind": "array",
                    "description": "test-value",
                    "dynamic_variable": "test-value",
                    "constant_value": {
                        "key": "test-value"
                    },
                    "is_omitted": true,
                    "type": "object",
                    "required": [
                        "test-value"
                    ]
                }
            }
        ],
        "self_subagent": {
            "execution_mode": "immediate",
            "timeout_secs": 10,
            "description": "test-value"
        },
        "pre_tool_speech": "force"
    }
    JSON;

    $instance = \ElevenLabs\Types\SubagentConfigInput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
