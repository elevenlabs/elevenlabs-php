<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class OpenAiAudioConfigOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "input": {
            "format": {
                "rate": 1
            },
            "transcription": {
                "language": "test-value"
            },
            "turn_detection": {
                "create_response": true,
                "interrupt_response": true,
                "threshold": 1,
                "prefix_padding_ms": 1,
                "silence_duration_ms": 1,
                "turn_timeout": 1
            },
            "pacing": "realtime"
        },
        "output": {
            "format": {
                "type": "audio/pcm"
            },
            "voice": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\OpenAiAudioConfigOutput::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
