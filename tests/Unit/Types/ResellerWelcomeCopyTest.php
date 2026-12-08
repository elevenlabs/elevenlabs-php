<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerWelcomeCopyTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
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
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerWelcomeCopy::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
