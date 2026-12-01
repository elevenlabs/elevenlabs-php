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
class TicketEventAiAgentAuthorResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\TicketEventAiAgentAuthorResponseType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  #[JsonProperty('id', required: true)]
  public string $id;

  #[JsonProperty('name', required: true)]
  public ?string $name;

  /**
   * @param array{
   *   type: value-of<\ElevenLabs\Types\TicketEventAiAgentAuthorResponseType>,
   *   id: string,
   *   name: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'];
    $this->id = $values['id'];
    $this->name = $values['name'];

    $this->_dirtyFields = [
      'type' => true,
      'id' => true,
      'name' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    $parts[] = [
      'name' => 'id',
      'contents' => $this->id
    ];

    $parts[] = [
      'name' => 'name',
      'contents' => $this->name
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
