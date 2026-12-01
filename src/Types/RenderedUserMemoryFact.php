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
class RenderedUserMemoryFact extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * ID of the fact, to delete it on its own.
   */
  #[JsonProperty('id', required: true)]
  public string $id;

  /**
   * What the fact is about, e.g. `diet`.
   */
  #[JsonProperty('attribute', required: true)]
  public string $attribute;

  /**
   * The fact itself, e.g. `Is vegetarian.`
   */
  #[JsonProperty('text', required: true)]
  public string $text;

  /**
   * When it became true, or for an event when it happened.
   */
  #[JsonProperty('valid_from')]
  public ?string $validFrom;

  /**
   * When it stopped being true.
   */
  #[JsonProperty('valid_to')]
  public ?string $validTo;

  /**
   * When agents learned it.
   */
  #[JsonProperty('learned_at_unix_secs', required: true)]
  public int $learnedAtUnixSecs;

  /**
   * When agents stopped believing it. Unset while still believed.
   */
  #[JsonProperty('invalidated_at_unix_secs')]
  public ?int $invalidatedAtUnixSecs;

  /**
   * How many times the user has said it.
   */
  #[JsonProperty('reference_count', required: true)]
  public int $referenceCount;

  /**
   * The latest conversation in which the user said it.
   */
  #[JsonProperty('last_seen_conversation_id', required: true)]
  public string $lastSeenConversationId;

  /**
   * @param array{
   *   id: string,
   *   attribute: string,
   *   text: string,
   *   learnedAtUnixSecs: int,
   *   referenceCount: int,
   *   lastSeenConversationId: string,
   *   validFrom?: ?string,
   *   validTo?: ?string,
   *   invalidatedAtUnixSecs?: ?int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->id = $values['id'];
    $this->attribute = $values['attribute'];
    $this->text = $values['text'];
    $this->validFrom = $values['validFrom'] ?? null;
    $this->validTo = $values['validTo'] ?? null;
    $this->learnedAtUnixSecs = $values['learnedAtUnixSecs'];
    $this->invalidatedAtUnixSecs = $values['invalidatedAtUnixSecs'] ?? null;
    $this->referenceCount = $values['referenceCount'];
    $this->lastSeenConversationId = $values['lastSeenConversationId'];

    $this->_dirtyFields = [
      'id' => true,
      'attribute' => true,
      'text' => true,
      'learned_at_unix_secs' => true,
      'reference_count' => true,
      'last_seen_conversation_id' => true
    ];
    if (array_key_exists('validFrom', $values)) {
      $this->_dirtyFields['valid_from'] = true;
    }
    if (array_key_exists('validTo', $values)) {
      $this->_dirtyFields['valid_to'] = true;
    }
    if (array_key_exists('invalidatedAtUnixSecs', $values)) {
      $this->_dirtyFields['invalidated_at_unix_secs'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'id',
      'contents' => $this->id
    ];

    $parts[] = [
      'name' => 'attribute',
      'contents' => $this->attribute
    ];

    $parts[] = [
      'name' => 'text',
      'contents' => $this->text
    ];

    if ($this->validFrom !== null) {
      $parts[] = [
        'name' => 'valid_from',
        'contents' => $this->validFrom
      ];
    }

    if ($this->validTo !== null) {
      $parts[] = [
        'name' => 'valid_to',
        'contents' => $this->validTo
      ];
    }

    $parts[] = [
      'name' => 'learned_at_unix_secs',
      'contents' => (string) $this->learnedAtUnixSecs
    ];

    if ($this->invalidatedAtUnixSecs !== null) {
      $parts[] = [
        'name' => 'invalidated_at_unix_secs',
        'contents' => (string) $this->invalidatedAtUnixSecs
      ];
    }

    $parts[] = [
      'name' => 'reference_count',
      'contents' => (string) $this->referenceCount
    ];

    $parts[] = [
      'name' => 'last_seen_conversation_id',
      'contents' => $this->lastSeenConversationId
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
