<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * Allows the agent to update the conversation state (e.g. dynamic variables)
 * using user-defined expressions.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class UpdateStateToolConfigOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\UpdateStateToolConfigOutputSystemToolType>
   */
  #[JsonProperty('system_tool_type', required: true)]
  public string $systemToolType;

  /**
   * @var \ElevenLabs\Types\StateUpdateOutput[]
   * List of state updates to apply.
   */
  #[
    JsonProperty('updates', required: true),
    ArrayType([\ElevenLabs\Types\StateUpdateOutput::class])
  ]
  public array $updates;

  /**
   * @param array{
   *   systemToolType: value-of<\ElevenLabs\Types\UpdateStateToolConfigOutputSystemToolType>,
   *   updates: \ElevenLabs\Types\StateUpdateOutput[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->systemToolType = $values['systemToolType'];
    $this->updates = $values['updates'];

    $this->_dirtyFields = [
      'system_tool_type' => true,
      'updates' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'system_tool_type',
      'contents' => $this->systemToolType
    ];

    $parts[] = [
      'name' => 'updates',
      'contents' => json_encode($this->updates),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->updates as $item) {
      $item->validate();
    }
    Validator::validateArray($this->updates, 'updates', maxItems: 50);
  }
}
