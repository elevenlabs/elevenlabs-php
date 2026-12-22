<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionTranscriptTurnTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "role": "receptionist",
        "message": "test-value",
        "time_in_call_secs": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionTranscriptTurn::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
