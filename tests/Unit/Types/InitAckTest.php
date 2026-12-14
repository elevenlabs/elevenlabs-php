<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class InitAckTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "init_ack",
        "auth_scheme": "ml-dsa-44",
        "sdk_name": "test-value",
        "sdk_version": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\InitAck::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
