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
class CreateTicketMessageResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('ticket_id', required: true)]
  public string $ticketId;

  #[JsonProperty('event', required: true)]
  public \ElevenLabs\Types\TicketMessageEventResponse $event;

  /**
   * @param array{
   *   ticketId: string,
   *   event: \ElevenLabs\Types\TicketMessageEventResponse,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->ticketId = $values['ticketId'];
    $this->event = $values['event'];

    $this->_dirtyFields = [
      'ticket_id' => true,
      'event' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'ticket_id',
      'contents' => $this->ticketId
    ];

    $parts[] = [
      'name' => 'event',
      'contents' => json_encode($this->event),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->event->validate();
  }
}
