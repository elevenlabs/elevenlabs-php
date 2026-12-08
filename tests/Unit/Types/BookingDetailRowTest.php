<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class BookingDetailRowTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "label": [
            {
                "type": "text",
                "value": "test-value"
            }
        ],
        "value": [
            {
                "type": "text",
                "value": "test-value"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\BookingDetailRow::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
