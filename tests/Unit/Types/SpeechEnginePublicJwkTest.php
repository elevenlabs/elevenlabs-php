<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class SpeechEnginePublicJwkTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "kid": "test-value",
        "kty": "AKP",
        "alg": "ML-DSA-44",
        "use": "sig",
        "pub": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\SpeechEnginePublicJwk::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
