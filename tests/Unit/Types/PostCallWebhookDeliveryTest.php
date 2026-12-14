<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class PostCallWebhookDeliveryTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "status": "delivered",
        "reason": "not_configured",
        "http_status_code": 1,
        "webhook_id": "test-value",
        "attempts": 1,
        "updated_at_unix_secs": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\PostCallWebhookDelivery::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
