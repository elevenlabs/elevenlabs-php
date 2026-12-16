<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class EagerEndOfTurnTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "message_type": "eager_end_of_turn",
        "channel_index": 1,
        "text": "test-value",
        "turn_probability": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\EagerEndOfTurn::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
