<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ContentGuardrailOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "execution_mode": "streaming",
        "config": {
            "sexual": {
                "is_enabled": true
            },
            "violence": {
                "is_enabled": true
            },
            "harassment": {
                "is_enabled": true
            },
            "self_harm": {
                "is_enabled": true
            },
            "profanity": {
                "is_enabled": true
            },
            "religion_or_politics": {
                "is_enabled": true
            },
            "medical_and_legal_information": {
                "is_enabled": true
            }
        },
        "trigger_action": {
            "type": "end_call"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\ContentGuardrailOutput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
