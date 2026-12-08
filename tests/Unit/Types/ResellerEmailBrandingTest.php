<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class ResellerEmailBrandingTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "brand_color": "test-value",
        "button_text_color": "test-value",
        "language": "en"
    }
    JSON;

    $instance = \ElevenLabs\Types\ResellerEmailBranding::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
