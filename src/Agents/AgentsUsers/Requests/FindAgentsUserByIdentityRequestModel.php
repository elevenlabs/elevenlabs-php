<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\AgentsUsers\Requests;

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
class FindAgentsUserByIdentityRequestModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Namespace of the identity, e.g. `external` for the `user_id` a conversation initiation webhook or API request gave, or `email`.
   */
  #[JsonProperty('namespace')]
  public ?string $namespace;

  /**
   * Value of the identity.
   */
  #[JsonProperty('value', required: true)]
  public string $value;

  /**
   * @param array{
   *   value: string,
   *   namespace?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->namespace = $values['namespace'] ?? null;
    $this->value = $values['value'];

    $this->_dirtyFields = [
      'value' => true
    ];
    if (array_key_exists('namespace', $values)) {
      $this->_dirtyFields['namespace'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->namespace !== null) {
      $parts[] = [
        'name' => 'namespace',
        'contents' => $this->namespace
      ];
    }

    $parts[] = [
      'name' => 'value',
      'contents' => $this->value
    ];

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->value, 'value', minLength: 1);
  }
}
