<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class AgentWorkflowRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "edges": {
            "key": {
                "source": "test-value",
                "target": "test-value",
                "forward_condition": {
                    "label": "test-value"
                },
                "backward_condition": {
                    "label": "test-value"
                },
                "reroutes": [
                    {
                        "x": 1,
                        "y": 1
                    }
                ]
            }
        },
        "nodes": {
            "key": {
                "label": "test-value",
                "edge_order": [
                    "test-value"
                ]
            }
        },
        "prevent_subagent_loops": true
    }
    JSON;

    $instance = \ElevenLabs\Types\AgentWorkflowRequestModel::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
