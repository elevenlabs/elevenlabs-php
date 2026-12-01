<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TicketEventRequesterAuthorResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "id": "test-value",
        "first_name": "test-value",
        "last_name": "test-value",
        "full_name": "test-value",
        "email": "test-value",
        "type": "requester"
    }
    JSON;

    $instance = \ElevenLabs\Types\TicketEventRequesterAuthorResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
