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
class TicketSlaPolicyResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('id', required: true)]
  public string $id;

  #[JsonProperty('name', required: true)]
  public string $name;

  #[JsonProperty('description', required: true)]
  public ?string $description;

  /**
   * @var \ElevenLabs\Types\TicketSlaPolicyTargetOutput[]
   */
  #[
    JsonProperty('targets', required: true),
    ArrayType([\ElevenLabs\Types\TicketSlaPolicyTargetOutput::class])
  ]
  public array $targets;

  #[JsonProperty('archived', required: true)]
  public bool $archived;

  #[JsonProperty('created_at_unix_secs', required: true)]
  public int $createdAtUnixSecs;

  #[JsonProperty('updated_at_unix_secs', required: true)]
  public int $updatedAtUnixSecs;

  /**
   * @param array{
   *   id: string,
   *   name: string,
   *   description: ?string,
   *   targets: \ElevenLabs\Types\TicketSlaPolicyTargetOutput[],
   *   archived: bool,
   *   createdAtUnixSecs: int,
   *   updatedAtUnixSecs: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->id = $values['id'];
    $this->name = $values['name'];
    $this->description = $values['description'];
    $this->targets = $values['targets'];
    $this->archived = $values['archived'];
    $this->createdAtUnixSecs = $values['createdAtUnixSecs'];
    $this->updatedAtUnixSecs = $values['updatedAtUnixSecs'];

    $this->_dirtyFields = [
      'id' => true,
      'name' => true,
      'description' => true,
      'targets' => true,
      'archived' => true,
      'created_at_unix_secs' => true,
      'updated_at_unix_secs' => true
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
      'name' => 'description',
      'contents' => $this->description
    ];

    $parts[] = [
      'name' => 'targets',
      'contents' => json_encode($this->targets),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'archived',
      'contents' => $this->archived ? 'true' : 'false'
    ];

    $parts[] = [
      'name' => 'created_at_unix_secs',
      'contents' => (string) $this->createdAtUnixSecs
    ];

    $parts[] = [
      'name' => 'updated_at_unix_secs',
      'contents' => (string) $this->updatedAtUnixSecs
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->targets as $item) {
      $item->validate();
    }
  }
}
