<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class CompositionPlanTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "chunks": [
            {
                "text": "test-value",
                "duration_ms": 3000,
                "positive_styles": [
                    "test-value"
                ],
                "negative_styles": [
                    "test-value"
                ],
                "context_adherence": "low",
                "condition_strength": "low"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\CompositionPlan::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
