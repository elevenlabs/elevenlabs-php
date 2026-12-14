<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class KnowledgeBaseChunkEntry extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\KnowledgeBaseChunkEntryType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  #[JsonProperty('document_id', required: true)]
  public string $documentId;

  #[JsonProperty('content', required: true)]
  public string $content;

  #[JsonProperty('source_url')]
  public ?string $sourceUrl;

  /**
   * @param array{
   *   type: value-of<\ElevenLabs\Types\KnowledgeBaseChunkEntryType>,
   *   documentId: string,
   *   content: string,
   *   sourceUrl?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'];
    $this->documentId = $values['documentId'];
    $this->content = $values['content'];
    $this->sourceUrl = $values['sourceUrl'] ?? null;

    $this->_dirtyFields = [
      'type' => true,
      'document_id' => true,
      'content' => true
    ];
    if (array_key_exists('sourceUrl', $values)) {
      $this->_dirtyFields['source_url'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    $parts[] = [
      'name' => 'document_id',
      'contents' => $this->documentId
    ];

    $parts[] = [
      'name' => 'content',
      'contents' => $this->content
    ];

    if ($this->sourceUrl !== null) {
      $parts[] = [
        'name' => 'source_url',
        'contents' => $this->sourceUrl
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
