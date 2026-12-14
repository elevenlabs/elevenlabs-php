<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Unit\Types;

use PHPUnit\Framework\TestCase;

class KnowledgeBaseDocumentEntryTest extends TestCase
{
  public function testFullyPopulatedRoundTrip(): void
  {
    $json = <<<'JSON'
    {
        "type": "document",
        "document_id": "test-value",
        "content": "test-value",
        "truncated": true
    }
    JSON;

    $instance = \ElevenLabs\Types\KnowledgeBaseDocumentEntry::fromArray(json_decode($json, true));

    $this->assertJsonStringEqualsJsonString($json, json_encode($instance));
  }
}
