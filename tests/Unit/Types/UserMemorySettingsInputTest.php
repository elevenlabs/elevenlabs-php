<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class UserMemorySettingsInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "enabled": true,
        "scale": "minimal",
        "identity_policy": {
            "rules": [
                {
                    "verification_method": "unverified"
                }
            ]
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\UserMemorySettingsInput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
