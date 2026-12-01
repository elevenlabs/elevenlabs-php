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
class UpdateTicketSlaPolicyRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('name')]
  public ?string $name;

  #[JsonProperty('description')]
  public ?string $description;

  /**
   * @var \ElevenLabs\Types\TicketSlaPolicyTargetInput[]|null
   */
  #[JsonProperty('targets'), ArrayType([\ElevenLabs\Types\TicketSlaPolicyTargetInput::class])]
  public ?array $targets;

  #[JsonProperty('archived')]
  public ?bool $archived;

  /**
   * @param array{
   *   name?: ?string,
   *   description?: ?string,
   *   targets?: \ElevenLabs\Types\TicketSlaPolicyTargetInput[]|null,
   *   archived?: ?bool,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->name = $values['name'] ?? null;
    $this->description = $values['description'] ?? null;
    $this->targets = $values['targets'] ?? null;
    $this->archived = $values['archived'] ?? null;

    if (array_key_exists('name', $values)) {
      $this->_dirtyFields['name'] = true;
    }
    if (array_key_exists('description', $values)) {
      $this->_dirtyFields['description'] = true;
    }
    if (array_key_exists('targets', $values)) {
      $this->_dirtyFields['targets'] = true;
    }
    if (array_key_exists('archived', $values)) {
      $this->_dirtyFields['archived'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->name !== null) {
      $parts[] = [
        'name' => 'name',
        'contents' => $this->name
      ];
    }

    if ($this->description !== null) {
      $parts[] = [
        'name' => 'description',
        'contents' => $this->description
      ];
    }

    if ($this->targets !== null) {
      $parts[] = [
        'name' => 'targets',
        'contents' => json_encode($this->targets),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->archived !== null) {
      $parts[] = [
        'name' => 'archived',
        'contents' => $this->archived ? 'true' : 'false'
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->name, 'name', minLength: 1, maxLength: 120);
    Validator::validateString($this->description, 'description', maxLength: 1000);
    foreach ($this->targets ?? [] as $item) {
      $item->validate();
    }
    Validator::validateArray($this->targets, 'targets', minItems: 1);
  }
}
