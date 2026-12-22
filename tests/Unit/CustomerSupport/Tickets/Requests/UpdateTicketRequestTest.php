<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\Tickets\Requests;

use PHPUnit\Framework\TestCase;

class UpdateTicketRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "archived": true,
        "subject": "test-value",
        "status": "open",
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

    $instance = \ElevenLabs\CustomerSupport\Tickets\Requests\UpdateTicketRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
