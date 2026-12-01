<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\SlaPolicies\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class CreateTicketSlaPolicyRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('name', required: true)]
  public string $name;

  #[JsonProperty('description')]
  public ?string $description;

  /**
   * @var \ElevenLabs\Types\TicketSlaPolicyTargetInput[]
   */
  #[
    JsonProperty('targets', required: true),
    ArrayType([\ElevenLabs\Types\TicketSlaPolicyTargetInput::class])
  ]
  public array $targets;

  /**
   * @param array{
   *   name: string,
   *   targets: \ElevenLabs\Types\TicketSlaPolicyTargetInput[],
   *   description?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->name = $values['name'];
    $this->description = $values['description'] ?? null;
    $this->targets = $values['targets'];

    $this->_dirtyFields = [
      'name' => true,
      'targets' => true
    ];
    if (array_key_exists('description', $values)) {
      $this->_dirtyFields['description'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'name',
      'contents' => $this->name
    ];

    if ($this->description !== null) {
      $parts[] = [
        'name' => 'description',
        'contents' => $this->description
      ];
    }

    $parts[] = [
      'name' => 'targets',
      'contents' => json_encode($this->targets),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->name, 'name', minLength: 1, maxLength: 120);
    Validator::validateString($this->description, 'description', maxLength: 1000);
    foreach ($this->targets as $item) {
      $item->validate();
    }
    Validator::validateArray($this->targets, 'targets', minItems: 1);
  }
}
