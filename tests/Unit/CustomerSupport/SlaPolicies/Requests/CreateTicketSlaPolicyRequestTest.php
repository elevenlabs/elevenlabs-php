<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\SlaPolicies\Requests;

use PHPUnit\Framework\TestCase;

class CreateTicketSlaPolicyRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "name": "test-value",
        "description": "test-value",
        "targets": [
            {
                "metric": "first_response",
                "priority": "low",
                "duration_secs": 1
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\CustomerSupport\SlaPolicies\Requests\CreateTicketSlaPolicyRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
