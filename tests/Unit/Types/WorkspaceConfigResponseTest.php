<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class WorkspaceConfigResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "version": 1,
        "config": {
            "policy": {
                "timezone": "test-value"
            },
            "agent_policies": {
                "key": {
                    "timezone": "test-value"
                }
            },
            "whatsapp_voice_policy": {
                "timezone": "test-value"
            }
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\WorkspaceConfigResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
