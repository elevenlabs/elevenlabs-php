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
class TicketTagIdsChangedEventResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('id', required: true)]
  public string $id;

  /**
   * @var value-of<\ElevenLabs\Types\TicketEventVisibility>
   */
  #[JsonProperty('visibility', required: true)]
  public string $visibility;

  #[JsonProperty('author', required: true)]
  public \ElevenLabs\Types\TicketTagIdsChangedEventResponseAuthor $author;

  #[JsonProperty('created_at_unix_secs', required: true)]
  public int $createdAtUnixSecs;

  /**
   * @var value-of<\ElevenLabs\Types\TicketTagIdsChangedEventResponseType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  /**
   * @var string[]
   */
  #[JsonProperty('before', required: true), ArrayType(['string'])]
  public array $before;

  /**
   * @var string[]
   */
  #[JsonProperty('after', required: true), ArrayType(['string'])]
  public array $after;

  /**
   * @param array{
   *   id: string,
   *   visibility: value-of<\ElevenLabs\Types\TicketEventVisibility>,
   *   author: \ElevenLabs\Types\TicketTagIdsChangedEventResponseAuthor,
   *   createdAtUnixSecs: int,
   *   type: value-of<\ElevenLabs\Types\TicketTagIdsChangedEventResponseType>,
   *   before: string[],
   *   after: string[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->id = $values['id'];
    $this->visibility = $values['visibility'];
    $this->author = $values['author'];
    $this->createdAtUnixSecs = $values['createdAtUnixSecs'];
    $this->type = $values['type'];
    $this->before = $values['before'];
    $this->after = $values['after'];

    $this->_dirtyFields = [
      'id' => true,
      'visibility' => true,
      'author' => true,
      'created_at_unix_secs' => true,
      'type' => true,
      'before' => true,
      'after' => true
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
      'name' => 'visibility',
      'contents' => $this->visibility
    ];

    $parts[] = [
      'name' => 'author',
      'contents' => json_encode($this->author),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'created_at_unix_secs',
      'contents' => (string) $this->createdAtUnixSecs
    ];

    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    foreach ($this->before as $item) {
      $parts[] = [
        'name' => 'before',
        'contents' => $item
      ];
    }

    foreach ($this->after as $item) {
      $parts[] = [
        'name' => 'after',
        'contents' => $item
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
