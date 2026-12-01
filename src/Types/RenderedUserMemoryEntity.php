<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class RenderedUserMemoryEntity extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * ID of the entity, to delete it with everything known about it.
   */
  #[JsonProperty('id', required: true)]
  public string $id;

  /**
   * e.g. `Piotr N`. The user themselves is `user`.
   */
  #[JsonProperty('name', required: true)]
  public string $name;

  /**
   * e.g. `person`, `company`, `dog`.
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  /**
   * Whether this is the user themselves.
   */
  #[JsonProperty('is_user', required: true)]
  public bool $isUser;

  /**
   * @var \ElevenLabs\Types\RenderedUserMemoryFact[]
   * How the user relates to it, e.g. `colleague`.
   */
  #[
    JsonProperty('relations', required: true),
    ArrayType([\ElevenLabs\Types\RenderedUserMemoryFact::class])
  ]
  public array $relations;

  /**
   * @var \ElevenLabs\Types\RenderedUserMemoryFact[]
   * What holds about it until something replaces it.
   */
  #[
    JsonProperty('facts', required: true),
    ArrayType([\ElevenLabs\Types\RenderedUserMemoryFact::class])
  ]
  public array $facts;

  /**
   * @var \ElevenLabs\Types\RenderedUserMemoryFact[]
   * Things that happened once.
   */
  #[
    JsonProperty('events', required: true),
    ArrayType([\ElevenLabs\Types\RenderedUserMemoryFact::class])
  ]
  public array $events;

  /**
   * @param array{
   *   id: string,
   *   name: string,
   *   type: string,
   *   isUser: bool,
   *   relations: \ElevenLabs\Types\RenderedUserMemoryFact[],
   *   facts: \ElevenLabs\Types\RenderedUserMemoryFact[],
   *   events: \ElevenLabs\Types\RenderedUserMemoryFact[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->id = $values['id'];
    $this->name = $values['name'];
    $this->type = $values['type'];
    $this->isUser = $values['isUser'];
    $this->relations = $values['relations'];
    $this->facts = $values['facts'];
    $this->events = $values['events'];

    $this->_dirtyFields = [
      'id' => true,
      'name' => true,
      'type' => true,
      'is_user' => true,
      'relations' => true,
      'facts' => true,
      'events' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'id',
      'contents' => $this->id
    ];

    $parts[] = [
      'name' => 'name',
      'contents' => $this->name
    ];

    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    $parts[] = [
      'name' => 'is_user',
      'contents' => $this->isUser ? 'true' : 'false'
    ];

    $parts[] = [
      'name' => 'relations',
      'contents' => json_encode($this->relations),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'facts',
      'contents' => json_encode($this->facts),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'events',
      'contents' => json_encode($this->events),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->relations as $item) {
      $item->validate();
    }
    foreach ($this->facts as $item) {
      $item->validate();
    }
    foreach ($this->events as $item) {
      $item->validate();
    }
  }
}
