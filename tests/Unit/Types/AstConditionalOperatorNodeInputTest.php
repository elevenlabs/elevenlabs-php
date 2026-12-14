<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class AstConditionalOperatorNodeInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "conditional_operator",
        "condition": {
            "value": "test-value"
        },
        "trueExpression": {
            "value": "test-value"
        },
        "falseExpression": {
            "value": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\AstConditionalOperatorNodeInput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
