<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class UpdateStateToolSuccessModelOutputTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "result_type": "update_state_success",
        "status": "success",
        "updates": {
            "key": "test-value"
        }
    }
    JSON;

    $instance = \ElevenLabs\Types\UpdateStateToolSuccessModelOutput::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
