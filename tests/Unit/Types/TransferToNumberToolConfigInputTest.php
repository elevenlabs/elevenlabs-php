<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class TransferToNumberToolConfigInputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "system_tool_type": "transfer_to_number",
        "transfers": [
            {
                "custom_sip_headers": [
                    {
                        "key": "test-value",
                        "value": "test-value"
                    }
                ],
                "transfer_destination": {
                    "phone_number": "test-value"
                },
                "transfer_type": "blind",
                "sip_refer_play_dialtone": true,
                "uui": {
                    "data": "test-value",
                    "protocol_discriminator": "test-value"
                },
                "post_dial_digits": {
                    "value": "test-value"
                },
                "phone_number": "test-value",
                "condition": "test-value"
            }
        ],
        "transfer_rules": [
            {
                "provider_configs": [
                    {
                        "config": {
                            "transfer_destination": {
                                "destination": "test-value"
                            }
                        }
                    }
                ],
                "condition": "test-value"
            }
        ],
        "enable_client_message": true
    }
    JSON;

    $instance = \ElevenLabs\Types\TransferToNumberToolConfigInput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
