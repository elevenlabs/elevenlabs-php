<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ClientSecretResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "value": "test-value",
        "expires_at": 1,
        "session": {
            "type": "realtime",
            "model": "eleven_realtime_v1_mini",
            "instructions": "test-value",
            "output_modalities": [
                "test-value"
            ],
            "audio": {
                "input": {
                    "format": {
                        "rate": 1
                    }
                }
            },
            "tools": [
                {
                    "name": "test-value",
                    "description": "test-value",
                    "parameters": {
                        "key": "test-value"
                    },
                    "response_timeout_secs": 1
                }
            ],
            "tool_choice": "test-value",
            "temperature": 1,
            "max_response_output_tokens": 1,
            "max_duration_seconds": 60,
            "tracing": "auto"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\ClientSecretResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
