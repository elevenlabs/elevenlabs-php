<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TicketHumanAgentAssigneeResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "human_agent",
        "id": "test-value",
        "name": "test-value",
        "email": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\TicketHumanAgentAssigneeResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
