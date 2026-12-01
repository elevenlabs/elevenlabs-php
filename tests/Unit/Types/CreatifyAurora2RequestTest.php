<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class CreatifyAurora2RequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "webhook": {
            "type": "all"
        },
        "model_id": "creatify-aurora-2",
        "image": {
            "type": "generation",
            "generation_id": "test-value"
        },
        "audio": {
            "type": "generation",
            "generation_id": "test-value"
        },
        "resolution": "480p"
    }
    JSON;

    $instance = \ElevenLabs\Types\CreatifyAurora2Request::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
