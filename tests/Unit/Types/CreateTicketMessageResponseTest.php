<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class CreateTicketMessageResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "ticket_id": "test-value",
        "event": {
            "id": "test-value",
            "visibility": "public",
            "author": {
                "id": "test-value",
                "first_name": "test-value",
                "last_name": "test-value",
                "full_name": "test-value",
                "email": "test-value",
                "type": "requester"
            },
            "created_at_unix_secs": 1,
            "type": "message",
            "body": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\CreateTicketMessageResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
