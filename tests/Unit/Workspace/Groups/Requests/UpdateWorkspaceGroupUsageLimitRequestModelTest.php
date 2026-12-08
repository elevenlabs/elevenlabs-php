<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Workspace\Groups\Requests;

use PHPUnit\Framework\TestCase;

class UpdateWorkspaceGroupUsageLimitRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "usage_limit": 0
    }
    JSON;

    $instance = \ElevenLabs\Workspace\Groups\Requests\UpdateWorkspaceGroupUsageLimitRequestModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
