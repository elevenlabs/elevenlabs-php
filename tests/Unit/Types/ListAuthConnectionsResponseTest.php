<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ListAuthConnectionsResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "auth_connections": [
            {
                "name": "test-value",
                "provider": "test-value",
                "client_id": "test-value",
                "token_url": "test-value",
                "scopes": [
                    "test-value"
                ],
                "extra_params": {
                    "key": "test-value"
                },
                "basic_auth_in_header": true,
                "id": "test-value",
                "status_detail": "test-value",
                "status_updated_at": "test-value",
                "custom_headers": {
                    "key": "test-value"
                }
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\ListAuthConnectionsResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
