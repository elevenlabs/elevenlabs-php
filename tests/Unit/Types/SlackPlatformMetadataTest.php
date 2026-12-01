<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class SlackPlatformMetadataTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "conversation_initiation_source": "slack_integration",
        "channel_id": "test-value",
        "thread_ts": "test-value",
        "slack_user_id": "test-value",
        "team_id": "test-value",
        "trigger_message_ts": "test-value",
        "channel_type": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\SlackPlatformMetadata::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
