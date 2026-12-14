<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Tickets\Requests;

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
class UpdateTicketRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('archived')]
  public ?bool $archived;

  #[JsonProperty('subject')]
  public ?string $subject;

  /**
   * @var ?value-of<\ElevenLabs\Types\TicketStatus>
   */
  #[JsonProperty('status')]
  public ?string $status;

  /**
   * @var ?value-of<\ElevenLabs\Types\TicketPriority>
   */
  #[JsonProperty('priority')]
  public ?string $priority;

  #[JsonProperty('deadline_at_unix_secs')]
  public ?int $deadlineAtUnixSecs;

  /**
   * @var string[]|null
   */
  #[JsonProperty('tag_ids'), ArrayType(['string'])]
  public ?array $tagIds;

  #[JsonProperty('assignee')]
  public ?\ElevenLabs\CustomerSupport\Tickets\Types\UpdateTicketRequestAssignee $assignee;

  #[JsonProperty('secondary_assignee')]
  public ?\ElevenLabs\CustomerSupport\Tickets\Types\UpdateTicketRequestSecondaryAssignee $secondaryAssignee;

  /**
   * @var \ElevenLabs\Types\TicketSubscriberRequest[]|null
   */
  #[JsonProperty('subscribers'), ArrayType([\ElevenLabs\Types\TicketSubscriberRequest::class])]
  public ?array $subscribers;

  /**
   * @param array{
   *   archived?: ?bool,
   *   subject?: ?string,
   *   status?: ?value-of<\ElevenLabs\Types\TicketStatus>,
   *   priority?: ?value-of<\ElevenLabs\Types\TicketPriority>,
   *   deadlineAtUnixSecs?: ?int,
   *   tagIds?: string[]|null,
   *   assignee?: ?\ElevenLabs\CustomerSupport\Tickets\Types\UpdateTicketRequestAssignee,
   *   secondaryAssignee?: ?\ElevenLabs\CustomerSupport\Tickets\Types\UpdateTicketRequestSecondaryAssignee,
   *   subscribers?: \ElevenLabs\Types\TicketSubscriberRequest[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->archived = $values['archived'] ?? null;
    $this->subject = $values['subject'] ?? null;
    $this->status = $values['status'] ?? null;
    $this->priority = $values['priority'] ?? null;
    $this->deadlineAtUnixSecs = $values['deadlineAtUnixSecs'] ?? null;
    $this->tagIds = $values['tagIds'] ?? null;
    $this->assignee = $values['assignee'] ?? null;
    $this->secondaryAssignee = $values['secondaryAssignee'] ?? null;
    $this->subscribers = $values['subscribers'] ?? null;

    if (array_key_exists('archived', $values)) {
      $this->_dirtyFields['archived'] = true;
    }
    if (array_key_exists('subject', $values)) {
      $this->_dirtyFields['subject'] = true;
    }
    if (array_key_exists('status', $values)) {
      $this->_dirtyFields['status'] = true;
    }
    if (array_key_exists('priority', $values)) {
      $this->_dirtyFields['priority'] = true;
    }
    if (array_key_exists('deadlineAtUnixSecs', $values)) {
      $this->_dirtyFields['deadline_at_unix_secs'] = true;
    }
    if (array_key_exists('tagIds', $values)) {
      $this->_dirtyFields['tag_ids'] = true;
    }
    if (array_key_exists('assignee', $values)) {
      $this->_dirtyFields['assignee'] = true;
    }
    if (array_key_exists('secondaryAssignee', $values)) {
      $this->_dirtyFields['secondary_assignee'] = true;
    }
    if (array_key_exists('subscribers', $values)) {
      $this->_dirtyFields['subscribers'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->archived !== null) {
      $parts[] = [
        'name' => 'archived',
        'contents' => $this->archived ? 'true' : 'false'
      ];
    }

    if ($this->subject !== null) {
      $parts[] = [
        'name' => 'subject',
        'contents' => $this->subject
      ];
    }

    if ($this->status !== null) {
      $parts[] = [
        'name' => 'status',
        'contents' => $this->status
      ];
    }

    if ($this->priority !== null) {
      $parts[] = [
        'name' => 'priority',
        'contents' => $this->priority
      ];
    }

    if ($this->deadlineAtUnixSecs !== null) {
      $parts[] = [
        'name' => 'deadline_at_unix_secs',
        'contents' => (string) $this->deadlineAtUnixSecs
      ];
    }

    if ($this->tagIds !== null) {
      foreach ($this->tagIds ?? [] as $item) {
        $parts[] = [
          'name' => 'tag_ids',
          'contents' => $item
        ];
      }
    }

    if ($this->assignee !== null) {
      $parts[] = [
        'name' => 'assignee',
        'contents' => json_encode($this->assignee),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->secondaryAssignee !== null) {
      $parts[] = [
        'name' => 'secondary_assignee',
        'contents' => json_encode($this->secondaryAssignee),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->subscribers !== null) {
      $parts[] = [
        'name' => 'subscribers',
        'contents' => json_encode($this->subscribers),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->subscribers ?? [] as $item) {
      $item->validate();
    }
  }
}
