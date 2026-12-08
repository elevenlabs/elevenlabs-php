<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class BulkOperationResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "batch_id": "test-value",
        "operation": "test-value",
        "status": "pending",
        "error": {
            "code": "test-value",
            "message": "test-value"
        },
        "counts": {
            "total": 1,
            "succeeded": 1,
            "failed": 1,
            "pending": 1
        },
        "created_at_unix": 1,
        "updated_at_unix": 1,
        "completed_at_unix": 1,
        "rows": [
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
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\BulkOperationResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
