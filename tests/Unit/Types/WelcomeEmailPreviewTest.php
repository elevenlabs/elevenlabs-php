<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class WelcomeEmailPreviewTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "brand_values": {
            "key": "test-value"
        },
        "from_line": "test-value",
        "product_name": "test-value",
        "logo_url": "test-value",
        "brand_color": "test-value",
        "button_text_color": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\WelcomeEmailPreview::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
