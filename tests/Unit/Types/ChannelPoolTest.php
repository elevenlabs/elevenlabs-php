<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ChannelPoolTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "channels": [
            "phone"
        ],
        "included_units": 0,
        "overage_price_per_unit_usd": 0
    }
    JSON;

    $instance = \ElevenLabs\Types\ChannelPool::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
