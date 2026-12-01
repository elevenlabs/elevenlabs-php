<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Procedures\Requests;

use PHPUnit\Framework\TestCase;

class UpdateProcedureVisibilityRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "visibility": {
            "expression": {
                "type": "string_literal",
                "value": "test-value"
            }
        }
    }
    JSON;

    $instance = \ElevenLabs\Agents\Procedures\Requests\UpdateProcedureVisibilityRequestModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
