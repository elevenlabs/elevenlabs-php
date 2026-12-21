<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Realtime\Requests;

use PHPUnit\Framework\TestCase;

class CreateConversationGroupRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "title": "test-value",
        "description": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Agents\Realtime\Requests\CreateConversationGroupRequestModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
