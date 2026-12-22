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
class DependentEnvironmentVariableIdentifier extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('id', required: true)]
  public string $id;

  #[JsonProperty('label', required: true)]
  public string $label;

  /**
   * @param array{
   *   id: string,
   *   label: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->id = $values['id'];
    $this->label = $values['label'];

    $this->_dirtyFields = [
      'id' => true,
      'label' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'id',
      'contents' => $this->id
    ];

    $parts[] = [
      'name' => 'label',
      'contents' => $this->label
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
