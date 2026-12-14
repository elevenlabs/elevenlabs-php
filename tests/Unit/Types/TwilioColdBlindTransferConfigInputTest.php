<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TwilioColdBlindTransferConfigInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "transfer_destination": {
            "destination": "test-value"
        },
        "post_dial_digits": {
            "value": "test-value"
        },
        "type": "twilio_cold_blind_transfer"
    }
    JSON;

    $instance = \ElevenLabs\Types\TwilioColdBlindTransferConfigInput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
