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
class CreateTicketRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('requester', required: true)]
  public ?\ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestRequester $requester;

  #[JsonProperty('author', required: true)]
  public \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestAuthor $author;

  #[JsonProperty('subject', required: true)]
  public string $subject;

  #[JsonProperty('description')]
  public ?string $description;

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
  public ?\ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestAssignee $assignee;

  #[JsonProperty('secondary_assignee')]
  public ?\ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestSecondaryAssignee $secondaryAssignee;

  /**
   * @var \ElevenLabs\Types\TicketSubscriberRequest[]|null
   */
  #[JsonProperty('subscribers'), ArrayType([\ElevenLabs\Types\TicketSubscriberRequest::class])]
  public ?array $subscribers;

  /**
   * @param array{
   *   requester: ?\ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestRequester,
   *   author: \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestAuthor,
   *   subject: string,
   *   description?: ?string,
   *   priority?: ?value-of<\ElevenLabs\Types\TicketPriority>,
   *   deadlineAtUnixSecs?: ?int,
   *   tagIds?: string[]|null,
   *   assignee?: ?\ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestAssignee,
   *   secondaryAssignee?: ?\ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestSecondaryAssignee,
   *   subscribers?: \ElevenLabs\Types\TicketSubscriberRequest[]|null,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->requester = $values['requester'];
    $this->author = $values['author'];
    $this->subject = $values['subject'];
    $this->description = $values['description'] ?? null;
    $this->priority = $values['priority'] ?? null;
    $this->deadlineAtUnixSecs = $values['deadlineAtUnixSecs'] ?? null;
    $this->tagIds = $values['tagIds'] ?? null;
    $this->assignee = $values['assignee'] ?? null;
    $this->secondaryAssignee = $values['secondaryAssignee'] ?? null;
    $this->subscribers = $values['subscribers'] ?? null;

    $this->_dirtyFields = [
      'requester' => true,
      'author' => true,
      'subject' => true
    ];
    if (array_key_exists('description', $values)) {
      $this->_dirtyFields['description'] = true;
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
    $parts[] = [
      'name' => 'requester',
      'contents' => json_encode($this->requester),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'author',
      'contents' => json_encode($this->author),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'subject',
      'contents' => $this->subject
    ];

    if ($this->description !== null) {
      $parts[] = [
        'name' => 'description',
        'contents' => $this->description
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
