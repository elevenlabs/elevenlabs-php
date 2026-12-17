<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class LipsyncResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "lipsync_id": "test-value",
        "status": "preparing",
        "model_id": "test-value",
        "reference": "test-value",
        "duration_s": 1,
        "outputs": {
            "synced_video": "test-value"
        },
        "error": {
            "code": "test-value",
            "message": "test-value",
            "retryable": true
        },
        "created_at": "2023-01-01T12:34:56Z",
        "completed_at": "2023-01-01T12:34:56Z",
        "expires_at": "2023-01-01T12:34:56Z"
    }
    JSON;

    $instance = \ElevenLabs\Types\LipsyncResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
