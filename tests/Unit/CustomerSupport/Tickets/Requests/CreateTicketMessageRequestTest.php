<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\Tickets\Requests;

use PHPUnit\Framework\TestCase;

class CreateTicketMessageRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "author": {
            "type": "requester"
        },
        "body": "test-value",
        "visibility": "public",
        "status": "open"
    }
    JSON;

    $instance = \ElevenLabs\CustomerSupport\Tickets\Requests\CreateTicketMessageRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
