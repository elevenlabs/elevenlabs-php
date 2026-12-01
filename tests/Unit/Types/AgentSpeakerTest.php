<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class AgentSpeakerTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "agent_speaker_event": {
            "voice_id": "test-value",
            "event_id": 1
        },
        "type": "agent_speaker"
    }
    JSON;

    $instance = \ElevenLabs\Types\AgentSpeaker::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
