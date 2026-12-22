<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionConversationKnowledgeGapTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "knowledge_gap_id": "test-value",
        "question": "test-value",
        "answer": "test-value",
        "status": "open",
        "created_at_unix": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionConversationKnowledgeGap::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
