<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class IssuePriorityChangeResponseModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "priority": "low",
        "changed_by_user_id": "test-value",
        "changed_at_unix_secs": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\IssuePriorityChangeResponseModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
