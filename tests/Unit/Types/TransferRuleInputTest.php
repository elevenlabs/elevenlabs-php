<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TransferRuleInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "provider_configs": [
            {
                "config": {
                    "transfer_destination": {
                        "destination": "test-value"
                    }
                }
            }
        ],
        "condition": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\TransferRuleInput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
