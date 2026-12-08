<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerWelcomeEmailResponseTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "copy": {
            "details_table": [
                {
                    "label": [
                        {
                            "type": "text",
                            "value": "test-value"
                        }
                    ],
                    "value": [
                        {
                            "type": "text",
                            "value": "test-value"
                        }
                    ]
                }
            ],
            "subject": [
                {
                    "type": "text",
                    "value": "test-value"
                }
            ],
            "heading": [
                {
                    "type": "text",
                    "value": "test-value"
                }
            ],
            "greeting": [
                {
                    "type": "text",
                    "value": "test-value"
                }
            ],
            "intro": [
                {
                    "type": "text",
                    "value": "test-value"
                }
            ],
            "body": [
                {
                    "type": "text",
                    "value": "test-value"
                }
            ],
            "cta_label": [
                {
                    "type": "text",
                    "value": "test-value"
                }
            ],
            "closing": [
                {
                    "type": "text",
                    "value": "test-value"
                }
            ]
        },
        "is_default": true,
        "language": "en",
        "allowed_placeholders": [
            "test-value"
        ],
        "preview": {
            "brand_values": {
                "key": "test-value"
            },
            "from_line": "test-value",
            "product_name": "test-value",
            "logo_url": "test-value",
            "brand_color": "test-value",
            "button_text_color": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerWelcomeEmailResponse::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
