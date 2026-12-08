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
class UpdateStateToolConfigInput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\UpdateStateToolConfigInputSystemToolType>
   */
  #[JsonProperty('system_tool_type')]
  public ?string $systemToolType;

  /**
   * @var \ElevenLabs\Types\StateUpdateInput[]
   * List of state updates to apply.
   */
  #[JsonProperty('updates', required: true), ArrayType([\ElevenLabs\Types\StateUpdateInput::class])]
  public array $updates;

  /**
   * @param array{
   *   updates: \ElevenLabs\Types\StateUpdateInput[],
   *   systemToolType?: ?value-of<\ElevenLabs\Types\UpdateStateToolConfigInputSystemToolType>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->systemToolType = $values['systemToolType'] ?? 'update_state';
    $this->updates = $values['updates'];

    $this->_dirtyFields = [
      'updates' => true
    ];
    if (array_key_exists('systemToolType', $values)) {
      $this->_dirtyFields['system_tool_type'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->systemToolType !== null) {
      $parts[] = [
        'name' => 'system_tool_type',
        'contents' => $this->systemToolType
      ];
    }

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
