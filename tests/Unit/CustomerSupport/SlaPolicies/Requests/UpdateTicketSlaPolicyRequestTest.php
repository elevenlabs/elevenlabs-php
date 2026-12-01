<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\SlaPolicies\Requests;

use PHPUnit\Framework\TestCase;

class UpdateTicketSlaPolicyRequestTest extends TestCase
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
        ],
        "archived": true
    }
    JSON;

    $instance = \ElevenLabs\CustomerSupport\SlaPolicies\Requests\UpdateTicketSlaPolicyRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
