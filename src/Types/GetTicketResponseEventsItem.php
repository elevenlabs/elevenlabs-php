<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;

/**
 * Discriminated union type (oneOf) representing exactly one of multiple possible types.
 *
 * This class implements a type-safe union where the value can be exactly one of the
 * defined variant types. It provides factory methods for construction, type-checking
 * methods, safe and throwing getters, and pattern matching for exhaustive handling.
 *
 * The oneOf pattern enforces that only one type can be present at a time, unlike anyOf
 * which allows multiple types simultaneously.
 */
class GetTicketResponseEventsItem extends JsonSerializableType
{
  /**
   * @var string The discriminator value identifying which variant is stored
   */
  public readonly string $type;

  /**
   * @var \ElevenLabs\Types\TicketMessageEventResponse|\ElevenLabs\Types\TicketCreatedEventResponse|\ElevenLabs\Types\TicketDeletedEventResponse|\ElevenLabs\Types\TicketArchivedEventResponse|\ElevenLabs\Types\TicketAssigneeChangedEventResponse|\ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse|\ElevenLabs\Types\TicketSubscribersChangedEventResponse|\ElevenLabs\Types\TicketSubjectChangedEventResponse|\ElevenLabs\Types\TicketPriorityChangedEventResponse|\ElevenLabs\Types\TicketStatusChangedEventResponse|\ElevenLabs\Types\TicketDeadlineChangedEventResponse|\ElevenLabs\Types\TicketTagIdsChangedEventResponse|array<string, mixed> The value, exactly one of the variant types
   */
  public readonly mixed $value;

  /**
   * @var int The type index identifying which variant type is stored
   */
  private int $typeIndex;

  /** The type index of a payload whose discriminator names no variant this SDK knows. */
  private const UNKNOWN = -1;

  /**
   * Whether the payload's discriminator named a variant this SDK does not know (a variant added to
   * the API after this SDK was generated). Its raw payload is kept, as Fern's `_unknown` variant does.
   *
   * Underscore-prefixed because a union may legitimately have a variant NAMED `unknown`, whose own
   * accessors are `isUnknown()`/`asUnknown()`. Declaring both is a fatal `Cannot redeclare` and the
   * class cannot load at all. The prefix matches Fern's `_unknown` sentinel and Java's
   * `_isUnknown()`/`_getUnknown()`, and a variant accessor is always `isX`/`asX`, never `_isX` --
   * so the two can never collide whatever a spec calls its variants.
   */
  public function _isUnknown(): bool
  {
    return $this->typeIndex === self::UNKNOWN;
  }

  /**
   * @return array<string, mixed> The raw payload of an unknown variant
   * @throws \RuntimeException if this GetTicketResponseEventsItem holds a known variant
   */
  public function _asUnknown(): array
  {
    if (!$this->_isUnknown()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain an unknown variant'
      );
    }
    /** @var array<string, mixed> $value */
    $value = $this->value;
    return $value;
  }

  /**
   * Private constructor - use factory methods to create instances
   * @param \ElevenLabs\Types\TicketMessageEventResponse|\ElevenLabs\Types\TicketCreatedEventResponse|\ElevenLabs\Types\TicketDeletedEventResponse|\ElevenLabs\Types\TicketArchivedEventResponse|\ElevenLabs\Types\TicketAssigneeChangedEventResponse|\ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse|\ElevenLabs\Types\TicketSubscribersChangedEventResponse|\ElevenLabs\Types\TicketSubjectChangedEventResponse|\ElevenLabs\Types\TicketPriorityChangedEventResponse|\ElevenLabs\Types\TicketStatusChangedEventResponse|\ElevenLabs\Types\TicketDeadlineChangedEventResponse|\ElevenLabs\Types\TicketTagIdsChangedEventResponse|array<string, mixed> $value
   */
  private function __construct($value, int $typeIndex)
  {
    $this->value = $value;
    $this->typeIndex = $typeIndex;
    $this->type = match ($typeIndex) {
      0 => 'message',
      1 => 'ticket_created',
      2 => 'ticket_deleted',
      3 => 'ticket_archived',
      4 => 'assignee_changed',
      5 => 'secondary_assignee_changed',
      6 => 'subscribers_changed',
      7 => 'subject_changed',
      8 => 'priority_changed',
      9 => 'status_changed',
      10 => 'deadline_changed',
      11 => 'tag_ids_changed',
      self::UNKNOWN => '_unknown',
      default => throw new \UnexpectedValueException("Unknown type index: $typeIndex")
    };
  }

  // Factory methods
  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketMessageEventResponse
   */
  public static function message(\ElevenLabs\Types\TicketMessageEventResponse $message): self
  {
    return new self($message, 0);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketCreatedEventResponse
   */
  public static function ticketCreated(
    \ElevenLabs\Types\TicketCreatedEventResponse $ticketCreated
  ): self {
    return new self($ticketCreated, 1);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketDeletedEventResponse
   */
  public static function ticketDeleted(
    \ElevenLabs\Types\TicketDeletedEventResponse $ticketDeleted
  ): self {
    return new self($ticketDeleted, 2);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketArchivedEventResponse
   */
  public static function ticketArchived(
    \ElevenLabs\Types\TicketArchivedEventResponse $ticketArchived
  ): self {
    return new self($ticketArchived, 3);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketAssigneeChangedEventResponse
   */
  public static function assigneeChanged(
    \ElevenLabs\Types\TicketAssigneeChangedEventResponse $assigneeChanged
  ): self {
    return new self($assigneeChanged, 4);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse
   */
  public static function secondaryAssigneeChanged(
    \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse $secondaryAssigneeChanged
  ): self {
    return new self($secondaryAssigneeChanged, 5);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketSubscribersChangedEventResponse
   */
  public static function subscribersChanged(
    \ElevenLabs\Types\TicketSubscribersChangedEventResponse $subscribersChanged
  ): self {
    return new self($subscribersChanged, 6);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketSubjectChangedEventResponse
   */
  public static function subjectChanged(
    \ElevenLabs\Types\TicketSubjectChangedEventResponse $subjectChanged
  ): self {
    return new self($subjectChanged, 7);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketPriorityChangedEventResponse
   */
  public static function priorityChanged(
    \ElevenLabs\Types\TicketPriorityChangedEventResponse $priorityChanged
  ): self {
    return new self($priorityChanged, 8);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketStatusChangedEventResponse
   */
  public static function statusChanged(
    \ElevenLabs\Types\TicketStatusChangedEventResponse $statusChanged
  ): self {
    return new self($statusChanged, 9);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketDeadlineChangedEventResponse
   */
  public static function deadlineChanged(
    \ElevenLabs\Types\TicketDeadlineChangedEventResponse $deadlineChanged
  ): self {
    return new self($deadlineChanged, 10);
  }

  /**
   * Create a GetTicketResponseEventsItem instance containing a \ElevenLabs\Types\TicketTagIdsChangedEventResponse
   */
  public static function tagIdsChanged(
    \ElevenLabs\Types\TicketTagIdsChangedEventResponse $tagIdsChanged
  ): self {
    return new self($tagIdsChanged, 11);
  }

  // Type checking methods
  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketMessageEventResponse
   */
  public function isMessage(): bool
  {
    return $this->typeIndex === 0;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketCreatedEventResponse
   */
  public function isTicketCreated(): bool
  {
    return $this->typeIndex === 1;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketDeletedEventResponse
   */
  public function isTicketDeleted(): bool
  {
    return $this->typeIndex === 2;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketArchivedEventResponse
   */
  public function isTicketArchived(): bool
  {
    return $this->typeIndex === 3;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketAssigneeChangedEventResponse
   */
  public function isAssigneeChanged(): bool
  {
    return $this->typeIndex === 4;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse
   */
  public function isSecondaryAssigneeChanged(): bool
  {
    return $this->typeIndex === 5;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketSubscribersChangedEventResponse
   */
  public function isSubscribersChanged(): bool
  {
    return $this->typeIndex === 6;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketSubjectChangedEventResponse
   */
  public function isSubjectChanged(): bool
  {
    return $this->typeIndex === 7;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketPriorityChangedEventResponse
   */
  public function isPriorityChanged(): bool
  {
    return $this->typeIndex === 8;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketStatusChangedEventResponse
   */
  public function isStatusChanged(): bool
  {
    return $this->typeIndex === 9;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketDeadlineChangedEventResponse
   */
  public function isDeadlineChanged(): bool
  {
    return $this->typeIndex === 10;
  }

  /**
   * Check if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketTagIdsChangedEventResponse
   */
  public function isTagIdsChanged(): bool
  {
    return $this->typeIndex === 11;
  }

  // Throwing getters (fail-fast)
  /**
   * Get the \ElevenLabs\Types\TicketMessageEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketMessageEventResponse
   */
  public function asMessage(): \ElevenLabs\Types\TicketMessageEventResponse
  {
    if (!$this->isMessage()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketMessageEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketCreatedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketCreatedEventResponse
   */
  public function asTicketCreated(): \ElevenLabs\Types\TicketCreatedEventResponse
  {
    if (!$this->isTicketCreated()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketCreatedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketDeletedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketDeletedEventResponse
   */
  public function asTicketDeleted(): \ElevenLabs\Types\TicketDeletedEventResponse
  {
    if (!$this->isTicketDeleted()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketDeletedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketArchivedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketArchivedEventResponse
   */
  public function asTicketArchived(): \ElevenLabs\Types\TicketArchivedEventResponse
  {
    if (!$this->isTicketArchived()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketArchivedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketAssigneeChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketAssigneeChangedEventResponse
   */
  public function asAssigneeChanged(): \ElevenLabs\Types\TicketAssigneeChangedEventResponse
  {
    if (!$this->isAssigneeChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketAssigneeChangedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse
   */
  public function asSecondaryAssigneeChanged(): \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse
  {
    if (!$this->isSecondaryAssigneeChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketSubscribersChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketSubscribersChangedEventResponse
   */
  public function asSubscribersChanged(): \ElevenLabs\Types\TicketSubscribersChangedEventResponse
  {
    if (!$this->isSubscribersChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketSubscribersChangedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketSubjectChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketSubjectChangedEventResponse
   */
  public function asSubjectChanged(): \ElevenLabs\Types\TicketSubjectChangedEventResponse
  {
    if (!$this->isSubjectChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketSubjectChangedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketPriorityChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketPriorityChangedEventResponse
   */
  public function asPriorityChanged(): \ElevenLabs\Types\TicketPriorityChangedEventResponse
  {
    if (!$this->isPriorityChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketPriorityChangedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketStatusChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketStatusChangedEventResponse
   */
  public function asStatusChanged(): \ElevenLabs\Types\TicketStatusChangedEventResponse
  {
    if (!$this->isStatusChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketStatusChangedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketDeadlineChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketDeadlineChangedEventResponse
   */
  public function asDeadlineChanged(): \ElevenLabs\Types\TicketDeadlineChangedEventResponse
  {
    if (!$this->isDeadlineChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketDeadlineChangedEventResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketTagIdsChangedEventResponse value
   * @throws \RuntimeException if this GetTicketResponseEventsItem does not contain a \ElevenLabs\Types\TicketTagIdsChangedEventResponse
   */
  public function asTagIdsChanged(): \ElevenLabs\Types\TicketTagIdsChangedEventResponse
  {
    if (!$this->isTagIdsChanged()) {
      throw new \RuntimeException(
        'GetTicketResponseEventsItem does not contain \ElevenLabs\Types\TicketTagIdsChangedEventResponse'
      );
    }
    return $this->value;
  }

  // Safe getters (return null)
  /**
   * Try to get the \ElevenLabs\Types\TicketMessageEventResponse value
   * @return \ElevenLabs\Types\TicketMessageEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketMessageEventResponse, null otherwise
   */
  public function tryAsMessage(): ?\ElevenLabs\Types\TicketMessageEventResponse
  {
    return $this->isMessage() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketCreatedEventResponse value
   * @return \ElevenLabs\Types\TicketCreatedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketCreatedEventResponse, null otherwise
   */
  public function tryAsTicketCreated(): ?\ElevenLabs\Types\TicketCreatedEventResponse
  {
    return $this->isTicketCreated() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketDeletedEventResponse value
   * @return \ElevenLabs\Types\TicketDeletedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketDeletedEventResponse, null otherwise
   */
  public function tryAsTicketDeleted(): ?\ElevenLabs\Types\TicketDeletedEventResponse
  {
    return $this->isTicketDeleted() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketArchivedEventResponse value
   * @return \ElevenLabs\Types\TicketArchivedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketArchivedEventResponse, null otherwise
   */
  public function tryAsTicketArchived(): ?\ElevenLabs\Types\TicketArchivedEventResponse
  {
    return $this->isTicketArchived() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketAssigneeChangedEventResponse value
   * @return \ElevenLabs\Types\TicketAssigneeChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketAssigneeChangedEventResponse, null otherwise
   */
  public function tryAsAssigneeChanged(): ?\ElevenLabs\Types\TicketAssigneeChangedEventResponse
  {
    return $this->isAssigneeChanged() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse value
   * @return \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse, null otherwise
   */
  public function tryAsSecondaryAssigneeChanged(): ?\ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse
  {
    return $this->isSecondaryAssigneeChanged() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketSubscribersChangedEventResponse value
   * @return \ElevenLabs\Types\TicketSubscribersChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketSubscribersChangedEventResponse, null otherwise
   */
  public function tryAsSubscribersChanged(): ?\ElevenLabs\Types\TicketSubscribersChangedEventResponse
  {
    return $this->isSubscribersChanged() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketSubjectChangedEventResponse value
   * @return \ElevenLabs\Types\TicketSubjectChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketSubjectChangedEventResponse, null otherwise
   */
  public function tryAsSubjectChanged(): ?\ElevenLabs\Types\TicketSubjectChangedEventResponse
  {
    return $this->isSubjectChanged() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketPriorityChangedEventResponse value
   * @return \ElevenLabs\Types\TicketPriorityChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketPriorityChangedEventResponse, null otherwise
   */
  public function tryAsPriorityChanged(): ?\ElevenLabs\Types\TicketPriorityChangedEventResponse
  {
    return $this->isPriorityChanged() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketStatusChangedEventResponse value
   * @return \ElevenLabs\Types\TicketStatusChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketStatusChangedEventResponse, null otherwise
   */
  public function tryAsStatusChanged(): ?\ElevenLabs\Types\TicketStatusChangedEventResponse
  {
    return $this->isStatusChanged() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketDeadlineChangedEventResponse value
   * @return \ElevenLabs\Types\TicketDeadlineChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketDeadlineChangedEventResponse, null otherwise
   */
  public function tryAsDeadlineChanged(): ?\ElevenLabs\Types\TicketDeadlineChangedEventResponse
  {
    return $this->isDeadlineChanged() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketTagIdsChangedEventResponse value
   * @return \ElevenLabs\Types\TicketTagIdsChangedEventResponse|null Returns the value if this GetTicketResponseEventsItem contains a \ElevenLabs\Types\TicketTagIdsChangedEventResponse, null otherwise
   */
  public function tryAsTagIdsChanged(): ?\ElevenLabs\Types\TicketTagIdsChangedEventResponse
  {
    return $this->isTagIdsChanged() ? $this->value : null;
  }

  /**
   * Pattern matching for exhaustive type handling
   * @template T
   * @param callable(\ElevenLabs\Types\TicketMessageEventResponse): T $onMessage
   * @param callable(\ElevenLabs\Types\TicketCreatedEventResponse): T $onTicketCreated
   * @param callable(\ElevenLabs\Types\TicketDeletedEventResponse): T $onTicketDeleted
   * @param callable(\ElevenLabs\Types\TicketArchivedEventResponse): T $onTicketArchived
   * @param callable(\ElevenLabs\Types\TicketAssigneeChangedEventResponse): T $onAssigneeChanged
   * @param callable(\ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse): T $onSecondaryAssigneeChanged
   * @param callable(\ElevenLabs\Types\TicketSubscribersChangedEventResponse): T $onSubscribersChanged
   * @param callable(\ElevenLabs\Types\TicketSubjectChangedEventResponse): T $onSubjectChanged
   * @param callable(\ElevenLabs\Types\TicketPriorityChangedEventResponse): T $onPriorityChanged
   * @param callable(\ElevenLabs\Types\TicketStatusChangedEventResponse): T $onStatusChanged
   * @param callable(\ElevenLabs\Types\TicketDeadlineChangedEventResponse): T $onDeadlineChanged
   * @param callable(\ElevenLabs\Types\TicketTagIdsChangedEventResponse): T $onTagIdsChanged
   * @return T
   */
  public function match(
    callable $onMessage,
    callable $onTicketCreated,
    callable $onTicketDeleted,
    callable $onTicketArchived,
    callable $onAssigneeChanged,
    callable $onSecondaryAssigneeChanged,
    callable $onSubscribersChanged,
    callable $onSubjectChanged,
    callable $onPriorityChanged,
    callable $onStatusChanged,
    callable $onDeadlineChanged,
    callable $onTagIdsChanged
  ): mixed {
    return match ($this->typeIndex) {
      0 => $onMessage($this->value),
      1 => $onTicketCreated($this->value),
      2 => $onTicketDeleted($this->value),
      3 => $onTicketArchived($this->value),
      4 => $onAssigneeChanged($this->value),
      5 => $onSecondaryAssigneeChanged($this->value),
      6 => $onSubscribersChanged($this->value),
      7 => $onSubjectChanged($this->value),
      8 => $onPriorityChanged($this->value),
      9 => $onStatusChanged($this->value),
      10 => $onDeadlineChanged($this->value),
      11 => $onTagIdsChanged($this->value),
      default => throw new \UnexpectedValueException("Unknown type index: $this->typeIndex")
    };
  }

  /**
   * Deserialize from data - try each type in order
   * @param array<string, mixed> $data
   * @return self
   * @throws \InvalidArgumentException if data doesn't match any type
   */
  public static function fromArray(array $data): self
  {
    // Best-match-wins: collect every variant that fromArray() accepted,
    // score each by how many of the input keys it actually consumed
    // (looked up via the per-instance _dirtyFields populated by the
    // variant's own fromArray), then keep the highest-scoring one. Ties
    // break to the first-declared variant because PHP's usort is stable
    // when compared values are equal and we visit variants in order.
    // This is what makes oneOf with overlapping schemas (e.g. Cat & Dog
    // both have `name`, only Cat has `color`) pick the right variant
    // when discriminating fields are present.
    // The payload's own discriminator value picks the variant. Scoring alone ties whenever two
    // members have the same shape and differ only in that constant, and the first would win.
    if (is_array($data) && isset($data['type']) && is_string($data['type'])) {
      switch ($data['type']) {
        case 'assignee_changed':
          return new self(
            \ElevenLabs\Types\TicketAssigneeChangedEventResponse::fromArray($data),
            4
          );
        case 'deadline_changed':
          return new self(
            \ElevenLabs\Types\TicketDeadlineChangedEventResponse::fromArray($data),
            10
          );
        case 'message':
          return new self(\ElevenLabs\Types\TicketMessageEventResponse::fromArray($data), 0);
        case 'priority_changed':
          return new self(
            \ElevenLabs\Types\TicketPriorityChangedEventResponse::fromArray($data),
            8
          );
        case 'secondary_assignee_changed':
          return new self(
            \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse::fromArray($data),
            5
          );
        case 'status_changed':
          return new self(\ElevenLabs\Types\TicketStatusChangedEventResponse::fromArray($data), 9);
        case 'subject_changed':
          return new self(\ElevenLabs\Types\TicketSubjectChangedEventResponse::fromArray($data), 7);
        case 'subscribers_changed':
          return new self(
            \ElevenLabs\Types\TicketSubscribersChangedEventResponse::fromArray($data),
            6
          );
        case 'tag_ids_changed':
          return new self(\ElevenLabs\Types\TicketTagIdsChangedEventResponse::fromArray($data), 11);
        case 'ticket_archived':
          return new self(\ElevenLabs\Types\TicketArchivedEventResponse::fromArray($data), 3);
        case 'ticket_created':
          return new self(\ElevenLabs\Types\TicketCreatedEventResponse::fromArray($data), 1);
        case 'ticket_deleted':
          return new self(\ElevenLabs\Types\TicketDeletedEventResponse::fromArray($data), 2);
        default:
          // A variant the API added after this SDK was generated: kept, not rejected.
          return new self($data, self::UNKNOWN);
      }
    }

    /** @var list<array{instance: mixed, idx: int, score: int}> */
    $candidates = [];
    try {
      $candidate = \ElevenLabs\Types\TicketMessageEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 0, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketMessageEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketCreatedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 1, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketCreatedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketDeletedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 2, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketDeletedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketArchivedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 3, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketArchivedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketAssigneeChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 4, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketAssigneeChangedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 5, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketSecondaryAssigneeChangedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketSubscribersChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 6, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketSubscribersChangedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketSubjectChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 7, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketSubjectChangedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketPriorityChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 8, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketPriorityChangedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketStatusChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 9, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketStatusChangedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketDeadlineChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 10, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketDeadlineChangedEventResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketTagIdsChangedEventResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 11, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketTagIdsChangedEventResponse didn't match, continue to next type
    }

    if (count($candidates) === 0) {
      throw new \InvalidArgumentException(
        'Data does not match any GetTicketResponseEventsItem type'
      );
    }
    $best = $candidates[0];
    foreach ($candidates as $candidate) {
      if ($candidate['score'] > $best['score']) {
        $best = $candidate;
      }
    }
    return new self($best['instance'], $best['idx']);
  }

  /**
   * Serialize to JSON - returns the serialized inner value
   *
   * @return array<mixed>
   */
  public function jsonSerialize(): array
  {
    if ($this->_isUnknown()) {
      return $this->_asUnknown();
    }
    return $this->value->jsonSerialize();
  }
}
