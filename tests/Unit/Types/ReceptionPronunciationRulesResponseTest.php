<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionPronunciationRulesResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "rules": [
            {
                "word": "test-value",
                "pronunciation": "test-value"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionPronunciationRulesResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
