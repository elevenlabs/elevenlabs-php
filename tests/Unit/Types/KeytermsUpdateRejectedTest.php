<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class KeytermsUpdateRejectedTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "message_type": "keyterms_update_rejected",
        "channel_index": 1,
        "reason": "too_many_terms",
        "detail": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\KeytermsUpdateRejected::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
