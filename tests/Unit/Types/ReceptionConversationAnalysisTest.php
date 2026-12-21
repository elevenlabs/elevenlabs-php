<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionConversationAnalysisTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "title": "test-value",
        "summary": "test-value",
        "intent": "test-value",
        "priority": "emergency",
        "is_spam": true
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionConversationAnalysis::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
