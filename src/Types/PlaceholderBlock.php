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
class PlaceholderBlock extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\PlaceholderBlockType>
   */
  #[JsonProperty('type')]
  public ?string $type;

  #[JsonProperty('key', required: true)]
  public string $key;

  /**
   * @param array{
   *   key: string,
   *   type?: ?value-of<\ElevenLabs\Types\PlaceholderBlockType>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'] ?? 'placeholder';
    $this->key = $values['key'];

    $this->_dirtyFields = [
      'key' => true
    ];
    if (array_key_exists('type', $values)) {
      $this->_dirtyFields['type'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->type !== null) {
      $parts[] = [
        'name' => 'type',
        'contents' => $this->type
      ];
    }

    $parts[] = [
      'name' => 'key',
      'contents' => $this->key
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
