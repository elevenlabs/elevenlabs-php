<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Lipsync\Requests;

use PHPUnit\Framework\TestCase;

class BodyCreateLipsyncJobV1LipsyncPostTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "video_url": "test-value",
        "audio_url": "test-value",
        "model_id": "eleven_lipsync_v1",
        "reference": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Lipsync\Requests\BodyCreateLipsyncJobV1LipsyncPost::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
