<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class AstGreaterThanOrEqualsOperatorNodeInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "gte_operator",
        "left": {
            "value": "test-value"
        },
        "right": {
            "value": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\AstGreaterThanOrEqualsOperatorNodeInput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
