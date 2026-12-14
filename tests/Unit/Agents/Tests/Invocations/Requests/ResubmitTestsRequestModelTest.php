<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Tests\Invocations\Requests;

use PHPUnit\Framework\TestCase;

class ResubmitTestsRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "test_run_ids": [
            "test-value"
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
        "agent_id": "test-value",
        "branch_id": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Agents\Tests\Invocations\Requests\ResubmitTestsRequestModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
