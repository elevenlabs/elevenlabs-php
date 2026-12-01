<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class RenderedUserMemoryFactTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "id": "test-value",
        "attribute": "test-value",
        "text": "test-value",
        "valid_from": "test-value",
        "valid_to": "test-value",
        "learned_at_unix_secs": 1,
        "invalidated_at_unix_secs": 1,
        "reference_count": 1,
        "last_seen_conversation_id": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\RenderedUserMemoryFact::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
