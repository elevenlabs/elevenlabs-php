<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TicketRequesterBySlackRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "slack",
        "team_id": "test-value",
        "user_id": "test-value",
        "full_name": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\TicketRequesterBySlackRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
