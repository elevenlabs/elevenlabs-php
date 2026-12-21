<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Agents\Branches\Requests;

use PHPUnit\Framework\TestCase;

class BodyRevertABranchToAVersionV1ConvaiAgentsAgentIdBranchesBranchIdRevertPostTest extends
  TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "version_id": "test-value",
        "expected_tip_version_id": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Agents\Branches\Requests\BodyRevertABranchToAVersionV1ConvaiAgentsAgentIdBranchesBranchIdRevertPost::fromArray(
      json_decode($json, true)
    );

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
