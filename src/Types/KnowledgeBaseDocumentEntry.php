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
class KnowledgeBaseDocumentEntry extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\KnowledgeBaseDocumentEntryType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  #[JsonProperty('document_id', required: true)]
  public string $documentId;

  #[JsonProperty('content', required: true)]
  public string $content;

  /**
   * Whether the document was cut to the configured character limit.
   */
  #[JsonProperty('truncated')]
  public ?bool $truncated;

  /**
   * @param array{
   *   type: value-of<\ElevenLabs\Types\KnowledgeBaseDocumentEntryType>,
   *   documentId: string,
   *   content: string,
   *   truncated?: ?bool,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'];
    $this->documentId = $values['documentId'];
    $this->content = $values['content'];
    $this->truncated = $values['truncated'] ?? null;

    $this->_dirtyFields = [
      'type' => true,
      'document_id' => true,
      'content' => true
    ];
    if (array_key_exists('truncated', $values)) {
      $this->_dirtyFields['truncated'] = true;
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

    if ($this->truncated !== null) {
      $parts[] = [
        'name' => 'truncated',
        'contents' => $this->truncated ? 'true' : 'false'
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
