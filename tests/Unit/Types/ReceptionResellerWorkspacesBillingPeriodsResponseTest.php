<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionResellerWorkspacesBillingPeriodsResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "workspaces": [
            {
                "workspace_id": "test-value",
                "business_name": "test-value",
                "metadata": {
                    "key": "test-value"
                },
                "periods": [
                    {
                        "billing_cycle_id": "test-value",
                        "billing_period": "monthly_period",
                        "start_unix": 1,
                        "end_unix": 1,
                        "closed_by": "new_subscription",
                        "tier": {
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
                        },
                        "counters": {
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
                    }
                ]
            }
        ],
        "next_cursor": "test-value",
        "has_more": true
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionResellerWorkspacesBillingPeriodsResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
