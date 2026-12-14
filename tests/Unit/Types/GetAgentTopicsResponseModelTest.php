<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class GetAgentTopicsResponseModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "topics": [
            {
                "topic_id": "test-value",
                "label": "test-value",
                "description": "test-value",
                "conversation_count": 1,
                "parent_topic_id": "test-value",
                "x_2d": 1,
                "y_2d": 1,
                "metrics": {
                    "conversation_count": 1
                },
                "success_rate": 1
            }
        ],
        "window_start_unix_secs": 1,
        "window_end_unix_secs": 1,
        "aggregated_run_count": 1,
        "has_more": true,
        "next_cursor": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\GetAgentTopicsResponseModel::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
