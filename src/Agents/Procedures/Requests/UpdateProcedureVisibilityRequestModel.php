<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\Procedures\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class UpdateProcedureVisibilityRequestModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * The condition that controls if the procedure is visible to the agent in its procedure menu. Null clears it, so the procedure is always visible.
   */
  #[JsonProperty('visibility', required: true)]
  public ?\ElevenLabs\Types\ProcedureVisibilityInput $visibility;

  /**
   * @param array{
   *   visibility: ?\ElevenLabs\Types\ProcedureVisibilityInput,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->visibility = $values['visibility'];

    $this->_dirtyFields = [
      'visibility' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'visibility',
      'contents' => json_encode($this->visibility),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->visibility?->validate();
  }
}
