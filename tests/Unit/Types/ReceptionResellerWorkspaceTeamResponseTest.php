<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ReceptionResellerWorkspaceTeamResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "members": [
            {
                "user_id": "test-value",
                "email": "test-value",
                "first_name": "test-value",
                "is_owner": true,
                "is_admin": true,
                "picture_url": "test-value",
                "is_suspended": true
            }
        ],
        "invites": [
            {
                "email": "test-value",
                "seat_type": "workspace_admin",
                "inviting_user_email": "test-value",
                "created_at_unix": 1
            }
        ],
        "max_team_members": 1,
        "seats_used": 1
    }
    JSON;

    $instance = \ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
