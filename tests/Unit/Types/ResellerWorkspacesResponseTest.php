<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerWorkspacesResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "workspaces": [
            {
                "workspace_id": "test-value",
                "business_name": "test-value",
                "billing_tier": "test-value",
                "receptionist_count": 1,
                "calls_last_30_days": 1,
                "created_at_unix": 1,
                "subscription": {
                    "tier_id": "test-value",
                    "subscription_price_usd": 1,
                    "billing_period": "monthly_period",
                    "billing_period_end_unix": 1,
                    "cancel_at_unix": 1,
                    "pending_downgrade_tier": "test-value",
                    "pending_downgrade_at_unix": 1
                },
                "charge_customer": true,
                "can_delete": true,
                "has_payment_issue": true,
                "owner_email": "test-value",
                "onboarding_completed_at_unix": 1,
                "metadata": {
                    "key": "test-value"
                }
            }
        ],
        "total": 1,
        "next_cursor": "test-value",
        "has_more": true
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerWorkspacesResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
