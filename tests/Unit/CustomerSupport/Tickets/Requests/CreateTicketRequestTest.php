<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\Tickets\Requests;

use PHPUnit\Framework\TestCase;

class CreateTicketRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "requester": {
            "type": "user_id",
            "value": "test-value"
        },
        "author": {
            "type": "requester"
        },
        "subject": "test-value",
        "description": "test-value",
        "priority": "low",
        "deadline_at_unix_secs": 1,
        "tag_ids": [
            "test-value"
        ],
        "assignee": {
            "type": "ai_agent",
            "id": "test-value"
        },
        "secondary_assignee": {
            "type": "ai_agent",
            "id": "test-value"
        },
        "subscribers": [
            {
                "type": "human_agent",
                "id": "test-value"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\CustomerSupport\Tickets\Requests\CreateTicketRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
