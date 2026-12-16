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
class GetTicketResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('id', required: true)]
  public string $id;

  #[JsonProperty('subject', required: true)]
  public string $subject;

  #[JsonProperty('description', required: true)]
  public ?string $description;

  /**
   * @var value-of<\ElevenLabs\Types\TicketStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  /**
   * @var ?value-of<\ElevenLabs\Types\TicketPriority>
   */
  #[JsonProperty('priority', required: true)]
  public ?string $priority;

  #[JsonProperty('requester', required: true)]
  public ?\ElevenLabs\Types\TicketRequesterResponse $requester;

  /**
   * @var string[]
   */
  #[JsonProperty('tag_ids', required: true), ArrayType(['string'])]
  public array $tagIds;

  #[JsonProperty('assignee', required: true)]
  public ?\ElevenLabs\Types\GetTicketResponseAssignee $assignee;

  #[JsonProperty('secondary_assignee', required: true)]
  public ?\ElevenLabs\Types\GetTicketResponseSecondaryAssignee $secondaryAssignee;

  /**
   * @var \ElevenLabs\Types\TicketSubscriberResponse[]
   */
  #[
    JsonProperty('subscribers', required: true),
    ArrayType([\ElevenLabs\Types\TicketSubscriberResponse::class])
  ]
  public array $subscribers;

  #[JsonProperty('sla', required: true)]
  public ?\ElevenLabs\Types\TicketSlaSummaryResponse $sla;

  #[JsonProperty('deadline_at_unix_secs', required: true)]
  public ?int $deadlineAtUnixSecs;

  #[JsonProperty('created_at_unix_secs', required: true)]
  public int $createdAtUnixSecs;

  #[JsonProperty('updated_at_unix_secs', required: true)]
  public int $updatedAtUnixSecs;

  /**
   * @var \ElevenLabs\Types\GetTicketResponseEventsItem[]
   */
  #[
    JsonProperty('events', required: true),
    ArrayType([\ElevenLabs\Types\GetTicketResponseEventsItem::class])
  ]
  public array $events;

  /**
   * @param array{
   *   id: string,
   *   subject: string,
   *   description: ?string,
   *   status: value-of<\ElevenLabs\Types\TicketStatus>,
   *   priority: ?value-of<\ElevenLabs\Types\TicketPriority>,
   *   requester: ?\ElevenLabs\Types\TicketRequesterResponse,
   *   tagIds: string[],
   *   assignee: ?\ElevenLabs\Types\GetTicketResponseAssignee,
   *   secondaryAssignee: ?\ElevenLabs\Types\GetTicketResponseSecondaryAssignee,
   *   subscribers: \ElevenLabs\Types\TicketSubscriberResponse[],
   *   sla: ?\ElevenLabs\Types\TicketSlaSummaryResponse,
   *   deadlineAtUnixSecs: ?int,
   *   createdAtUnixSecs: int,
   *   updatedAtUnixSecs: int,
   *   events: \ElevenLabs\Types\GetTicketResponseEventsItem[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->id = $values['id'];
    $this->subject = $values['subject'];
    $this->description = $values['description'];
    $this->status = $values['status'];
    $this->priority = $values['priority'];
    $this->requester = $values['requester'];
    $this->tagIds = $values['tagIds'];
    $this->assignee = $values['assignee'];
    $this->secondaryAssignee = $values['secondaryAssignee'];
    $this->subscribers = $values['subscribers'];
    $this->sla = $values['sla'];
    $this->deadlineAtUnixSecs = $values['deadlineAtUnixSecs'];
    $this->createdAtUnixSecs = $values['createdAtUnixSecs'];
    $this->updatedAtUnixSecs = $values['updatedAtUnixSecs'];
    $this->events = $values['events'];

    $this->_dirtyFields = [
      'id' => true,
      'subject' => true,
      'description' => true,
      'status' => true,
      'priority' => true,
      'requester' => true,
      'tag_ids' => true,
      'assignee' => true,
      'secondary_assignee' => true,
      'subscribers' => true,
      'sla' => true,
      'deadline_at_unix_secs' => true,
      'created_at_unix_secs' => true,
      'updated_at_unix_secs' => true,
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
      'name' => 'subject',
      'contents' => $this->subject
    ];

    $parts[] = [
      'name' => 'description',
      'contents' => $this->description
    ];

    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
    ];

    $parts[] = [
      'name' => 'priority',
      'contents' => $this->priority
    ];

    $parts[] = [
      'name' => 'requester',
      'contents' => json_encode($this->requester),
      'headers' => ['Content-Type' => 'application/json']
    ];

    foreach ($this->tagIds as $item) {
      $parts[] = [
        'name' => 'tag_ids',
        'contents' => $item
      ];
    }

    $parts[] = [
      'name' => 'assignee',
      'contents' => json_encode($this->assignee),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'secondary_assignee',
      'contents' => json_encode($this->secondaryAssignee),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'subscribers',
      'contents' => json_encode($this->subscribers),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'sla',
      'contents' => json_encode($this->sla),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'deadline_at_unix_secs',
      'contents' => (string) $this->deadlineAtUnixSecs
    ];

    $parts[] = [
      'name' => 'created_at_unix_secs',
      'contents' => (string) $this->createdAtUnixSecs
    ];

    $parts[] = [
      'name' => 'updated_at_unix_secs',
      'contents' => (string) $this->updatedAtUnixSecs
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
    $this->requester?->validate();
    foreach ($this->subscribers as $item) {
      $item->validate();
    }
    $this->sla?->validate();
  }
}
