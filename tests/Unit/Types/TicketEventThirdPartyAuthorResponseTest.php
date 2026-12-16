<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TicketEventThirdPartyAuthorResponseTest extends TestCase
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
        "type": "third_party"
    }
    JSON;

    $instance = \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
