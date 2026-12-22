<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class PatchAgentIssueRequestModelTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "title": "test-value",
        "qa_comment": "test-value",
        "status": "open",
        "assignee_user_id": "test-value",
        "priority": "low",
        "labels": [
            "test-value"
        ]
    }
    JSON;

    $instance = \ElevenLabs\Types\PatchAgentIssueRequestModel::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
