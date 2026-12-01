<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\AgentsUsers\Requests;

use PHPUnit\Framework\TestCase;

class FindAgentsUserByIdentityRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "namespace": "test-value",
        "value": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Agents\AgentsUsers\Requests\FindAgentsUserByIdentityRequestModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
