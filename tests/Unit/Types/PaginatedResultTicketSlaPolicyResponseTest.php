<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class PaginatedResultTicketSlaPolicyResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "results": [
            {
                "id": "test-value",
                "name": "test-value",
                "description": "test-value",
                "targets": [
                    {
                        "metric": "first_response",
                        "priority": "low",
                        "duration_secs": 1
                    }
                ],
                "archived": true,
                "created_at_unix_secs": 1,
                "updated_at_unix_secs": 1
            }
        ],
        "next_cursor": "test-value",
        "has_more": true
    }
    JSON;

    $instance = \ElevenLabs\Types\PaginatedResultTicketSlaPolicyResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
