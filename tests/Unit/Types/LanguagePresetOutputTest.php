<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class LanguagePresetOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "overrides": {
            "asr": {
                "keywords": [
                    "test-value"
                ]
            },
            "turn": {
                "noisy_environment_message": "test-value"
            },
            "tts": {
                "model_id": "eleven_turbo_v2",
                "voice_id": "test-value",
                "stability": 1,
                "speed": 1,
                "similarity_boost": 1,
                "clone_strength": 1,
                "gain_db": 1
            },
            "conversation": {
                "text_only": true,
                "max_duration_seconds": 1
            },
            "agent": {
                "first_message": "test-value",
                "language": "test-value",
                "max_conversation_duration_message": "test-value"
            }
        },
        "first_message_translation": {
            "source_hash": "test-value",
            "text": "test-value"
        },
        "soft_timeout_translation": {
            "source_hash": "test-value",
            "text": "test-value"
        },
        "noisy_environment_message_translation": {
            "source_hash": "test-value",
            "text": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\LanguagePresetOutput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
