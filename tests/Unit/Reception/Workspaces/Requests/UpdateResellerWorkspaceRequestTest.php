<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Reception\Workspaces\Requests;

use PHPUnit\Framework\TestCase;

class UpdateResellerWorkspaceRequestTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "metadata": {
            "key": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Reception\Workspaces\Requests\UpdateResellerWorkspaceRequest::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
