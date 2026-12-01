<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\CustomerSupport\Requesters\Requests;

use PHPUnit\Framework\TestCase;

class SyncSlackRequestersRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "integration_connection_id": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\CustomerSupport\Requesters\Requests\SyncSlackRequestersRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
