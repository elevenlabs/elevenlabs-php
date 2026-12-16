<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerReceptionistUsageTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "channels": [
            {
                "channel": "phone",
                "quantity": 1
            }
        ],
        "llm_tokens": [
            {
                "charge_type": "llm_input_tokens",
                "model": "gpt-4o-mini",
                "quantity": 1
            }
        ],
        "agent_id": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerReceptionistUsage::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
