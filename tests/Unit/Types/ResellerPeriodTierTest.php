<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerPeriodTierTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "tier_id": "test-value",
        "tier_name": "test-value",
        "credits": 1,
        "channel_pools": [
            {
                "channels": [
                    "phone"
                ],
                "included_units": 1
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerPeriodTier::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
