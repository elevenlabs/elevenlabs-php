<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Reception\EmailBranding\Requests;

use PHPUnit\Framework\TestCase;

class ResellerEmailBrandingUpdateTest extends TestCase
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

    $instance = \ElevenLabs\Reception\EmailBranding\Requests\ResellerEmailBrandingUpdate::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
