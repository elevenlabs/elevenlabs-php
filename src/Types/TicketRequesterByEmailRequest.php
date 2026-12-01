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
class TicketRequesterByEmailRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\TicketRequesterByEmailRequestType>
   */
  #[JsonProperty('type')]
  public ?string $type;

  #[JsonProperty('value', required: true)]
  public string $value;

  #[JsonProperty('full_name')]
  public ?string $fullName;

  /**
   * @param array{
   *   value: string,
   *   type?: ?value-of<\ElevenLabs\Types\TicketRequesterByEmailRequestType>,
   *   fullName?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'] ?? 'email';
    $this->value = $values['value'];
    $this->fullName = $values['fullName'] ?? null;

    $this->_dirtyFields = [
      'value' => true
    ];
    if (array_key_exists('type', $values)) {
      $this->_dirtyFields['type'] = true;
    }
    if (array_key_exists('fullName', $values)) {
      $this->_dirtyFields['full_name'] = true;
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
      'name' => 'value',
      'contents' => $this->value
    ];

    if ($this->fullName !== null) {
      $parts[] = [
        'name' => 'full_name',
        'contents' => $this->fullName
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->value, 'value', minLength: 1);
    Validator::validateString($this->fullName, 'full_name', minLength: 1);
  }
}
