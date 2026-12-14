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

  /**
   * @var value-of<\ElevenLabs\Types\UpdateKeytermsMessageType>
   */
  #[JsonProperty('message_type', required: true)]
  public string $messageType;

  /**
   * @var string[]
   */
  #[JsonProperty('keyterms', required: true), ArrayType(['string'])]
  public array $keyterms;

  /**
   * @param array{
   *   messageType: value-of<\ElevenLabs\Types\UpdateKeytermsMessageType>,
   *   keyterms: string[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->messageType = $values['messageType'];
    $this->keyterms = $values['keyterms'];

    $this->_dirtyFields = [
      'message_type' => true,
      'keyterms' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'message_type',
      'contents' => $this->messageType
    ];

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
