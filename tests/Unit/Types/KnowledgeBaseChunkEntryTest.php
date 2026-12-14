<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class KnowledgeBaseChunkEntryTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "chunk",
        "document_id": "test-value",
        "content": "test-value",
        "source_url": "test-value"
    }
    JSON;

    $instance = \ElevenLabs\Types\KnowledgeBaseChunkEntry::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
