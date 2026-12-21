<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class WorkspaceServiceAccountListResponseModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "service-accounts": [
            {
                "service_account_user_id": "test-value",
                "name": "test-value",
                "created_at_unix": 1,
                "api-keys": [
                    {
                        "name": "test-value",
                        "hint": "test-value",
                        "key_id": "test-value",
                        "service_account_user_id": "test-value",
                        "created_at_unix": 1,
                        "is_disabled": true,
                        "permissions": [
                            "text_to_speech"
                        ],
                        "disable_reason": "trial_ended",
                        "character_limit": 1,
                        "character_count": 1,
                        "hashed_xi_api_key": "test-value",
                        "allowed_ips": [
                            "test-value"
                        ],
                        "third_party_disable_allowed": true,
                        "expires_at_unix": 1
                    }
                ],
                "default_sharing_groups": [
                    {
                        "group": {
                            "name": "test-value",
                            "id": "test-value",
                            "members": [
                                "test-value"
                            ],
                            "permissions": [
                                "text_to_speech"
                            ],
                            "character_count": 1,
                            "is_scim_synced": true,
                            "scim_frozen": true
                        },
                        "permission_level": "admin"
                    }
                ]
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\WorkspaceServiceAccountListResponseModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
