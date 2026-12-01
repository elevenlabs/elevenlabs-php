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
class TicketSubscribersChangedEventResponse extends JsonSerializableType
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
  public \ElevenLabs\Types\TicketSubscribersChangedEventResponseAuthor $author;

  #[JsonProperty('created_at_unix_secs', required: true)]
  public int $createdAtUnixSecs;

  /**
   * @var value-of<\ElevenLabs\Types\TicketSubscribersChangedEventResponseType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  /**
   * @var \ElevenLabs\Types\TicketSubscriberResponse[]
   */
  #[
    JsonProperty('before', required: true),
    ArrayType([\ElevenLabs\Types\TicketSubscriberResponse::class])
  ]
  public array $before;

  /**
   * @var \ElevenLabs\Types\TicketSubscriberResponse[]
   */
  #[
    JsonProperty('after', required: true),
    ArrayType([\ElevenLabs\Types\TicketSubscriberResponse::class])
  ]
  public array $after;

  /**
   * @param array{
   *   id: string,
   *   visibility: value-of<\ElevenLabs\Types\TicketEventVisibility>,
   *   author: \ElevenLabs\Types\TicketSubscribersChangedEventResponseAuthor,
   *   createdAtUnixSecs: int,
   *   type: value-of<\ElevenLabs\Types\TicketSubscribersChangedEventResponseType>,
   *   before: \ElevenLabs\Types\TicketSubscriberResponse[],
   *   after: \ElevenLabs\Types\TicketSubscriberResponse[],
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

    $parts[] = [
      'name' => 'before',
      'contents' => json_encode($this->before),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'after',
      'contents' => json_encode($this->after),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->before as $item) {
      $item->validate();
    }
    foreach ($this->after as $item) {
      $item->validate();
    }
  }
}
