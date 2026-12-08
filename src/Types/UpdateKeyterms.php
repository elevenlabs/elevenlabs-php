<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class UpdateKeyterms extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('message_type')]
  public ?string $messageType;

  /**
   * @var string[]
   */
  #[JsonProperty('keyterms', required: true), ArrayType(['string'])]
  public array $keyterms;

  /**
   * @param array{
   *   keyterms: string[],
   *   messageType?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->messageType = $values['messageType'] ?? null;
    $this->keyterms = $values['keyterms'];

    $this->_dirtyFields = [
      'keyterms' => true
    ];
    if (array_key_exists('messageType', $values)) {
      $this->_dirtyFields['message_type'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->messageType !== null) {
      $parts[] = [
        'name' => 'message_type',
        'contents' => $this->messageType
      ];
    }

    foreach ($this->keyterms as $item) {
      $parts[] = [
        'name' => 'keyterms',
        'contents' => $item
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
