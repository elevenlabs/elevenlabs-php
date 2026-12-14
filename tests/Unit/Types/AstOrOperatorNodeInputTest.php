<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class AstOrOperatorNodeInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "or_operator",
        "children": [
            {
                "value": "test-value"
            },
            {
                "value": "test-value"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\AstOrOperatorNodeInput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
