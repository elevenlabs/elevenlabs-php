<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ConvAiWebhooksTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "post_call_webhook_id": "test-value",
        "events": [
            "transcript"
        ],
        "transcript_format": "json",
        "include_envelope": true,
        "exclude_transcript": true,
        "lite_payload": true,
        "audio_as_url": true,
        "send_audio": true
    }
    JSON;

    $instance = \ElevenLabs\Types\ConvAiWebhooks::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
