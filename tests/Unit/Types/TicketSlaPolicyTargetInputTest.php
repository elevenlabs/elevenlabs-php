<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TicketSlaPolicyTargetInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "metric": "first_response",
        "priority": "low",
        "duration_secs": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\TicketSlaPolicyTargetInput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
