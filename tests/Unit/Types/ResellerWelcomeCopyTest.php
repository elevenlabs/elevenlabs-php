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
                        "value": "test-value"
                    }
                ],
                "value": [
                    {
                        "value": "test-value"
                    }
                ]
            }
        ],
        "subject": [
            {
                "value": "test-value"
            }
        ],
        "heading": [
            {
                "value": "test-value"
            }
        ],
        "greeting": [
            {
                "value": "test-value"
            }
        ],
        "intro": [
            {
                "value": "test-value"
            }
        ],
        "body": [
            {
                "value": "test-value"
            }
        ],
        "cta_label": [
            {
                "value": "test-value"
            }
        ],
        "closing": [
            {
                "value": "test-value"
            }
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerWelcomeCopy::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
