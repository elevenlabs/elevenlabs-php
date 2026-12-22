<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionConversationUsageTest extends TestCase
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
        "state": "within_allowance"
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionConversationUsage::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
