<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerLlmTokenUsageTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "charge_type": "llm_input_tokens",
        "model": "gpt-4o-mini",
        "quantity": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerLlmTokenUsage::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
