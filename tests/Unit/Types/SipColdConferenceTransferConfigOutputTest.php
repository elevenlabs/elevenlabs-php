<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class SipColdConferenceTransferConfigOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "custom_sip_headers": [
            {
                "type": "static",
                "key": "test-value",
                "value": "test-value"
            }
        ],
        "transfer_destination": {
            "destination": "test-value",
            "type": "phone"
        },
        "type": "sip_cold_conference_transfer"
    }
    JSON;

    $instance = \ElevenLabs\Types\SipColdConferenceTransferConfigOutput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
