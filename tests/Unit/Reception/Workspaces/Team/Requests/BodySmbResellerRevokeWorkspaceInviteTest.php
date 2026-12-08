<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Reception\Workspaces\Team\Requests;

use PHPUnit\Framework\TestCase;

class BodySmbResellerRevokeWorkspaceInviteTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "email": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Reception\Workspaces\Team\Requests\BodySmbResellerRevokeWorkspaceInvite::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
