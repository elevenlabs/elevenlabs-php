<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\OutboundCampaigns\Config\Requests;

use PHPUnit\Framework\TestCase;

class ReplaceWorkspaceConfigRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "expected_version": 1,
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

    $instance = \ElevenLabs\Agents\OutboundCampaigns\Config\Requests\ReplaceWorkspaceConfigRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
