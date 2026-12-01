<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * How the receptionist should say one word (or phrase) on calls.
 *
 * The rule rewrites only what the receptionist *says* — transcripts, messages
 * and everything written keep the original spelling.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ReceptionPronunciationRule extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('word', required: true)]
  public string $word;

  #[JsonProperty('pronunciation', required: true)]
  public string $pronunciation;

  /**
   * @param array{
   *   word: string,
   *   pronunciation: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->word = $values['word'];
    $this->pronunciation = $values['pronunciation'];

    $this->_dirtyFields = [
      'word' => true,
      'pronunciation' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'word',
      'contents' => $this->word
    ];

    $parts[] = [
      'name' => 'pronunciation',
      'contents' => $this->pronunciation
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
