<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class AstLessThanOrEqualsOperatorNodeInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "lte_operator",
        "left": {
            "value": "test-value"
        },
        "right": {
            "value": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\AstLessThanOrEqualsOperatorNodeInput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
