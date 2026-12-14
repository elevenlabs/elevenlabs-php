<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class DataCollectionResultCommonModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "data_collection_id": "test-value",
        "name": "test-value",
        "value": "test-value",
        "json_schema": {
            "type": "boolean",
            "description": "test-value",
            "enum": [
                "test-value"
            ],
            "is_system_provided": true,
            "dynamic_variable": "test-value",
            "allowed_values": {
                "dynamic_variable": "test-value",
                "skip_if_missing": true
            },
            "allowed_values_dynamic_variable": "test-value",
            "constant_value": "test-value",
            "is_omitted": true
        },
        "rationale": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\DataCollectionResultCommonModel::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
