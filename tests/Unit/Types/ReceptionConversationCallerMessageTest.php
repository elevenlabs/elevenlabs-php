<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionConversationCallerMessageTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "message_id": "test-value",
        "body": "test-value",
        "from_name": "test-value",
        "from_phone": "test-value",
        "phone_verified": true,
        "label": "test-value",
        "priority": "emergency",
        "created_at_unix": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionConversationCallerMessage::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
