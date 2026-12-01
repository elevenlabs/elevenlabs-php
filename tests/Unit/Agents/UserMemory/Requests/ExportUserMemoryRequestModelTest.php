<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\UserMemory\Requests;

use PHPUnit\Framework\TestCase;

class ExportUserMemoryRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "user_id": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Agents\UserMemory\Requests\ExportUserMemoryRequestModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
