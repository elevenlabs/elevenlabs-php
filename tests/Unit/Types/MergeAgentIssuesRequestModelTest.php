<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class MergeAgentIssuesRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "source_issue_ids": [
            "test-value"
        ],
        "source_ticket_ids": [
            "test-value"
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\MergeAgentIssuesRequestModel::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
