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
class ProcedureVisibilityOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('expression', required: true)]
  public \ElevenLabs\Types\AstNodeOutput $expression;

  /**
   * @param array{
   *   expression: \ElevenLabs\Types\AstNodeOutput,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->expression = $values['expression'];

    $this->_dirtyFields = [
      'expression' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'expression',
      'contents' => json_encode($this->expression),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
