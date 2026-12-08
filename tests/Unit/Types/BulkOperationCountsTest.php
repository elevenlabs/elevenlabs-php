<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class BulkOperationCountsTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "total": 1,
        "succeeded": 1,
        "failed": 1,
        "pending": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\BulkOperationCounts::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
