<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Reception\BulkOperations\Requests;

use PHPUnit\Framework\TestCase;

class CreateBulkOperationRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "operation": "test-value",
        "idempotency_key": "test-value",
        "rows": [
            {
                "key": "test-value"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Reception\BulkOperations\Requests\CreateBulkOperationRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
