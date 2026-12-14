<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerPeriodCountersTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "credits_used": 1,
        "overage_credits": 1,
        "channel_pools": [
            {
                "channels": [
                    "phone"
                ],
                "units_used": 1
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerPeriodCounters::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
