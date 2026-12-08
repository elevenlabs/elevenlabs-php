<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class BulkOperationsResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "bulk_operations": [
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
                "completed_at_unix": 1
            }
        ],
        "next_cursor": "test-value",
        "has_more": true
    }
    JSON;

    $instance = \ElevenLabs\Types\BulkOperationsResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
