<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class GetTicketResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "id": "test-value",
        "subject": "test-value",
        "description": "test-value",
        "status": "open",
        "priority": "low",
        "requester": {
            "id": "test-value",
            "first_name": "test-value",
            "last_name": "test-value",
            "full_name": "test-value",
            "email": "test-value"
        },
        "tag_ids": [
            "test-value"
        ],
        "assignee": {
            "type": "ai_agent",
            "id": "test-value",
            "name": "test-value"
        },
        "secondary_assignee": {
            "type": "ai_agent",
            "id": "test-value",
            "name": "test-value"
        },
        "subscribers": [
            {
                "type": "human_agent",
                "id": "test-value",
                "name": "test-value",
                "email": "test-value"
            }
        ],
        "sla": {
            "metric": "first_response",
            "duration_secs": 1,
            "started_at_unix_secs": 1,
            "due_at_unix_secs": 1
        },
        "deadline_at_unix_secs": 1,
        "created_at_unix_secs": 1,
        "updated_at_unix_secs": 1,
        "events": [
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
                "type": "message",
                "body": "test-value"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\GetTicketResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
