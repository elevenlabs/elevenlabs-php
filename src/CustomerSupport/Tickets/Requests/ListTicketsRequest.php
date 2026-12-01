<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Tickets\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Types\SortDirection;
use ElevenLabs\Types\TicketSortBy;

class ListTicketsRequest extends JsonSerializableType
{
  /**
   * @var ?int $pageSize
   */
  public ?int $pageSize;

  /**
   * @var ?string $cursor Used for fetching next page. Cursor is returned in the response.
   */
  public ?string $cursor;

  /**
   * @var ?string $search
   */
  public ?string $search;

  /**
   * @var ?array $status
   */
  public ?array $status;

  /**
   * @var ?array $priority
   */
  public ?array $priority;

  /**
   * @var ?array $slaStatus
   */
  public ?array $slaStatus;

  /**
   * @var ?array $deadlineStatus
   */
  public ?array $deadlineStatus;

  /**
   * @var ?array $requesterUserId
   */
  public ?array $requesterUserId;

  /**
   * @var ?array $assigneeId
   */
  public ?array $assigneeId;

  /**
   * @var ?array $tagIds Only return tickets with any of these tag IDs.
   */
  public ?array $tagIds;

  /**
   * @var ?bool $unassigned
   */
  public ?bool $unassigned;

  /**
   * @var ?value-of<TicketSortBy> $sortBy The field to sort the results by
   */
  public ?string $sortBy;

  /**
   * @var ?value-of<SortDirection> $sortDirection The direction to sort the results
   */
  public ?string $sortDirection;

  /**
   * @param array{
   *   pageSize?: ?int,
   *   cursor?: ?string,
   *   search?: ?string,
   *   status?: ?array,
   *   priority?: ?array,
   *   slaStatus?: ?array,
   *   deadlineStatus?: ?array,
   *   requesterUserId?: ?array,
   *   assigneeId?: ?array,
   *   tagIds?: ?array,
   *   unassigned?: ?bool,
   *   sortBy?: ?value-of<TicketSortBy>,
   *   sortDirection?: ?value-of<SortDirection>,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->pageSize = $values['pageSize'] ?? null;
    $this->cursor = $values['cursor'] ?? null;
    $this->search = $values['search'] ?? null;
    $this->status = $values['status'] ?? null;
    $this->priority = $values['priority'] ?? null;
    $this->slaStatus = $values['slaStatus'] ?? null;
    $this->deadlineStatus = $values['deadlineStatus'] ?? null;
    $this->requesterUserId = $values['requesterUserId'] ?? null;
    $this->assigneeId = $values['assigneeId'] ?? null;
    $this->tagIds = $values['tagIds'] ?? null;
    $this->unassigned = $values['unassigned'] ?? null;
    $this->sortBy = $values['sortBy'] ?? null;
    $this->sortDirection = $values['sortDirection'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'pageSize' => $data['page_size'] ?? null,
      'cursor' => $data['cursor'] ?? null,
      'search' => $data['search'] ?? null,
      'status' => $data['status'] ?? null,
      'priority' => $data['priority'] ?? null,
      'slaStatus' => $data['sla_status'] ?? null,
      'deadlineStatus' => $data['deadline_status'] ?? null,
      'requesterUserId' => $data['requester_user_id'] ?? null,
      'assigneeId' => $data['assignee_id'] ?? null,
      'tagIds' => $data['tag_ids'] ?? null,
      'unassigned' => $data['unassigned'] ?? null,
      'sortBy' => $data['sort_by'] ?? null,
      'sortDirection' => $data['sort_direction'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->pageSize !== null) {
      $result['page_size'] = $this->pageSize;
    }
    if ($this->cursor !== null) {
      $result['cursor'] = $this->cursor;
    }
    if ($this->search !== null) {
      $result['search'] = $this->search;
    }
    if ($this->status !== null) {
      $result['status'] = $this->status;
    }
    if ($this->priority !== null) {
      $result['priority'] = $this->priority;
    }
    if ($this->slaStatus !== null) {
      $result['sla_status'] = $this->slaStatus;
    }
    if ($this->deadlineStatus !== null) {
      $result['deadline_status'] = $this->deadlineStatus;
    }
    if ($this->requesterUserId !== null) {
      $result['requester_user_id'] = $this->requesterUserId;
    }
    if ($this->assigneeId !== null) {
      $result['assignee_id'] = $this->assigneeId;
    }
    if ($this->tagIds !== null) {
      $result['tag_ids'] = $this->tagIds;
    }
    if ($this->unassigned !== null) {
      $result['unassigned'] = $this->unassigned;
    }
    if ($this->sortBy !== null) {
      $result['sort_by'] = $this->sortBy;
    }
    if ($this->sortDirection !== null) {
      $result['sort_direction'] = $this->sortDirection;
    }
    return $result;
  }
}
