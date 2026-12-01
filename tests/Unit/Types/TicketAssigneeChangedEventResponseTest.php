<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TicketAssigneeChangedEventResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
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
        "type": "assignee_changed",
        "before": {
            "type": "ai_agent",
            "id": "test-value",
            "name": "test-value"
        },
        "after": {
            "type": "ai_agent",
            "id": "test-value",
            "name": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\TicketAssigneeChangedEventResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
