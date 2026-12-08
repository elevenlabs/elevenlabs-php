<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class BulkOperationRowResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "row": 1,
        "status": "pending",
        "workspace_id": "test-value",
        "error": {
            "code": "test-value",
            "message": "test-value"
        },
        "result": {
            "key": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\BulkOperationRowResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
