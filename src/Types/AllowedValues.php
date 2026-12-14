<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class AllowedValues extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Name of a dynamic variable that must resolve to a single permitted value, e.g. "ws_alpha", or a JSON array of permitted values, e.g. ["ws_alpha", "ws_beta"]. System variables work only if they resolve to a value or a list.
   */
  #[JsonProperty('dynamic_variable', required: true)]
  public string $dynamicVariable;

  /**
   * If true, the guard applies only when the dynamic variable is set; when it is missing, the LLM-provided value is accepted. If false, a missing variable rejects the call.
   */
  #[JsonProperty('skip_if_missing')]
  public ?bool $skipIfMissing;

  /**
   * @param array{
   *   dynamicVariable: string,
   *   skipIfMissing?: ?bool,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->dynamicVariable = $values['dynamicVariable'];
    $this->skipIfMissing = $values['skipIfMissing'] ?? null;

    $this->_dirtyFields = [
      'dynamic_variable' => true
    ];
    if (array_key_exists('skipIfMissing', $values)) {
      $this->_dirtyFields['skip_if_missing'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'dynamic_variable',
      'contents' => $this->dynamicVariable
    ];

    if ($this->skipIfMissing !== null) {
      $parts[] = [
        'name' => 'skip_if_missing',
        'contents' => $this->skipIfMissing ? 'true' : 'false'
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->dynamicVariable, 'dynamic_variable', minLength: 1);
  }
}
