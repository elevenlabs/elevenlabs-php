<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TtsConversationalConfigWorkflowOverrideOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "model_id": "eleven_turbo_v2",
        "voice_id": "test-value",
        "supported_voices": [
            {
                "label": "test-value",
                "voice_id": "test-value",
                "description": "test-value",
                "language": "test-value",
                "model_family": "turbo",
                "optimize_streaming_latency": 0,
                "stability": 0,
                "speed": 0.7,
                "similarity_boost": 0,
                "clone_strength": 0,
                "gain_db": -12
            }
        ],
        "expressive_mode": true,
        "suggested_audio_tags": [
            {
                "tag": "test-value",
                "description": "test-value"
            }
        ],
        "agent_output_audio_format": "pcm_8000",
        "optimize_streaming_latency": 0,
        "stability": 1,
        "speed": 1,
        "similarity_boost": 1,
        "clone_strength": 1,
        "gain_db": 1,
        "text_normalisation_type": "system_prompt",
        "pronunciation_dictionary_locators": [
            {
                "pronunciation_dictionary_id": "test-value",
                "version_id": "test-value"
            }
        ],
        "enable_phoneme_tags": true,
        "audio_effects": {
            "filter_preset_id": "test-value",
            "distance": 0,
            "environment_id": "test-value",
            "background_noise_id": "test-value",
            "send_level": 0,
            "pan": -1
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\TtsConversationalConfigWorkflowOverrideOutput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
