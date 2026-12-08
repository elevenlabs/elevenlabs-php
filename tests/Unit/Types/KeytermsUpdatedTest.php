<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class KeytermsUpdatedTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "message_type": "keyterms_updated",
        "channel_index": 1,
        "keyterm_count": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\KeytermsUpdated::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
