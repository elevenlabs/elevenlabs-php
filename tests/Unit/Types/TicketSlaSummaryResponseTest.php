<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TicketSlaSummaryResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "metric": "first_response",
        "duration_secs": 1,
        "started_at_unix_secs": 1,
        "due_at_unix_secs": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\TicketSlaSummaryResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
