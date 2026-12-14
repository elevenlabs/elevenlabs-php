<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Requests;

use PHPUnit\Framework\TestCase;

class RunAgentTestsRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "name": "test-value",
        "tests": [
            {
                "test_id": "test-value",
                "workflow_node_id": "test-value",
                "root_folder_id": "test-value",
                "root_folder_name": "test-value"
            }
        ],
        "agent_config_override": {
            "conversation_config": {
                "asr": {
                    "keywords": [
                        "test-value"
                    ]
                }
            },
            "platform_settings": {
                "archived": true,
                "summary_language": "test-value",
                "auto_translate_transcript_to_app_language": true
            },
            "workflow": {
                "prevent_subagent_loops": true
            }
        },
        "branch_id": "test-value",
        "repeat_count": 1
    }
    JSON;

    $instance = \ElevenLabs\Agents\Requests\RunAgentTestsRequestModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
