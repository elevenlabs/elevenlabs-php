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
class AgentIssueResponseModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('issue_id', required: true)]
  public string $issueId;

  /**
   * Deprecated: use `issue_id`.
   */
  #[JsonProperty('agentqa_ticket_id', required: true)]
  public string $agentqaTicketId;

  #[JsonProperty('workspace_id', required: true)]
  public string $workspaceId;

  #[JsonProperty('owner_user_id', required: true)]
  public string $ownerUserId;

  #[JsonProperty('agent_id', required: true)]
  public string $agentId;

  #[JsonProperty('needs_clustering', required: true)]
  public bool $needsClustering;

  /**
   * One-line headline for the agent issue. None only on issues created before titles existed.
   */
  #[JsonProperty('title', required: true)]
  public ?string $title;

  #[JsonProperty('issue_type')]
  public mixed $issueType;

  /**
   * @var string[]
   */
  #[JsonProperty('labels', required: true), ArrayType(['string'])]
  public array $labels;

  /**
   * @var string[]
   */
  #[JsonProperty('conversation_ids', required: true), ArrayType(['string'])]
  public array $conversationIds;

  #[JsonProperty('first_seen_unix_secs', required: true)]
  public ?int $firstSeenUnixSecs;

  #[JsonProperty('last_seen_unix_secs', required: true)]
  public ?int $lastSeenUnixSecs;

  #[JsonProperty('qa_comment', required: true)]
  public ?string $qaComment;

  /**
   * @var \ElevenLabs\Types\IssueCommentResponseModel[]
   * Discussion of how to resolve the agent issue, oldest first.
   */
  #[
    JsonProperty('comments', required: true),
    ArrayType([\ElevenLabs\Types\IssueCommentResponseModel::class])
  ]
  public array $comments;

  /**
   * @var \ElevenLabs\Types\IssueCommentResponseModel[]
   * Deprecated: use `comments`.
   */
  #[
    JsonProperty('ticket_comments', required: true),
    ArrayType([\ElevenLabs\Types\IssueCommentResponseModel::class])
  ]
  public array $ticketComments;

  /**
   * @var \ElevenLabs\Types\TurnCommentResponseModel[]
   */
  #[
    JsonProperty('turn_comments', required: true),
    ArrayType([\ElevenLabs\Types\TurnCommentResponseModel::class])
  ]
  public array $turnComments;

  /**
   * @var value-of<\ElevenLabs\Types\AgentIssueStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  /**
   * @var ?value-of<\ElevenLabs\Types\AgentIssuePriority>
   */
  #[JsonProperty('priority', required: true)]
  public ?string $priority;

  /**
   * @var \ElevenLabs\Types\IssuePriorityChangeResponseModel[]
   */
  #[
    JsonProperty('priority_changes', required: true),
    ArrayType([\ElevenLabs\Types\IssuePriorityChangeResponseModel::class])
  ]
  public array $priorityChanges;

  /**
   * @var \ElevenLabs\Types\IssueStatusChangeResponseModel[]
   */
  #[
    JsonProperty('status_changes', required: true),
    ArrayType([\ElevenLabs\Types\IssueStatusChangeResponseModel::class])
  ]
  public array $statusChanges;

  /**
   * The agent issue this one was merged into, set while its status is 'merged'.
   */
  #[JsonProperty('merged_into_issue_id')]
  public ?string $mergedIntoIssueId;

  /**
   * Deprecated: use `merged_into_issue_id`.
   */
  #[JsonProperty('merged_into_ticket_id')]
  public ?string $mergedIntoTicketId;

  /**
   * @var value-of<\ElevenLabs\Types\AgentIssueSource>
   */
  #[JsonProperty('source', required: true)]
  public string $source;

  #[JsonProperty('assignee_user_id', required: true)]
  public ?string $assigneeUserId;

  #[JsonProperty('created_at_unix_secs', required: true)]
  public int $createdAtUnixSecs;

  #[JsonProperty('updated_at_unix_secs', required: true)]
  public int $updatedAtUnixSecs;

  /**
   * Where the list's `search` query matched. Set only on searched lists.
   */
  #[JsonProperty('search_match')]
  public ?\ElevenLabs\Types\IssueSearchMatchResponseModel $searchMatch;

  /**
   * @param array{
   *   issueId: string,
   *   agentqaTicketId: string,
   *   workspaceId: string,
   *   ownerUserId: string,
   *   agentId: string,
   *   needsClustering: bool,
   *   title: ?string,
   *   labels: string[],
   *   conversationIds: string[],
   *   firstSeenUnixSecs: ?int,
   *   lastSeenUnixSecs: ?int,
   *   qaComment: ?string,
   *   comments: \ElevenLabs\Types\IssueCommentResponseModel[],
   *   ticketComments: \ElevenLabs\Types\IssueCommentResponseModel[],
   *   turnComments: \ElevenLabs\Types\TurnCommentResponseModel[],
   *   status: value-of<\ElevenLabs\Types\AgentIssueStatus>,
   *   priority: ?value-of<\ElevenLabs\Types\AgentIssuePriority>,
   *   priorityChanges: \ElevenLabs\Types\IssuePriorityChangeResponseModel[],
   *   statusChanges: \ElevenLabs\Types\IssueStatusChangeResponseModel[],
   *   source: value-of<\ElevenLabs\Types\AgentIssueSource>,
   *   assigneeUserId: ?string,
   *   createdAtUnixSecs: int,
   *   updatedAtUnixSecs: int,
   *   issueType?: mixed,
   *   mergedIntoIssueId?: ?string,
   *   mergedIntoTicketId?: ?string,
   *   searchMatch?: ?\ElevenLabs\Types\IssueSearchMatchResponseModel,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->issueId = $values['issueId'];
    $this->agentqaTicketId = $values['agentqaTicketId'];
    $this->workspaceId = $values['workspaceId'];
    $this->ownerUserId = $values['ownerUserId'];
    $this->agentId = $values['agentId'];
    $this->needsClustering = $values['needsClustering'];
    $this->title = $values['title'];
    $this->issueType = $values['issueType'] ?? null;
    $this->labels = $values['labels'];
    $this->conversationIds = $values['conversationIds'];
    $this->firstSeenUnixSecs = $values['firstSeenUnixSecs'];
    $this->lastSeenUnixSecs = $values['lastSeenUnixSecs'];
    $this->qaComment = $values['qaComment'];
    $this->comments = $values['comments'];
    $this->ticketComments = $values['ticketComments'];
    $this->turnComments = $values['turnComments'];
    $this->status = $values['status'];
    $this->priority = $values['priority'];
    $this->priorityChanges = $values['priorityChanges'];
    $this->statusChanges = $values['statusChanges'];
    $this->mergedIntoIssueId = $values['mergedIntoIssueId'] ?? null;
    $this->mergedIntoTicketId = $values['mergedIntoTicketId'] ?? null;
    $this->source = $values['source'];
    $this->assigneeUserId = $values['assigneeUserId'];
    $this->createdAtUnixSecs = $values['createdAtUnixSecs'];
    $this->updatedAtUnixSecs = $values['updatedAtUnixSecs'];
    $this->searchMatch = $values['searchMatch'] ?? null;

    $this->_dirtyFields = [
      'issue_id' => true,
      'agentqa_ticket_id' => true,
      'workspace_id' => true,
      'owner_user_id' => true,
      'agent_id' => true,
      'needs_clustering' => true,
      'title' => true,
      'labels' => true,
      'conversation_ids' => true,
      'first_seen_unix_secs' => true,
      'last_seen_unix_secs' => true,
      'qa_comment' => true,
      'comments' => true,
      'ticket_comments' => true,
      'turn_comments' => true,
      'status' => true,
      'priority' => true,
      'priority_changes' => true,
      'status_changes' => true,
      'source' => true,
      'assignee_user_id' => true,
      'created_at_unix_secs' => true,
      'updated_at_unix_secs' => true
    ];
    if (array_key_exists('issueType', $values)) {
      $this->_dirtyFields['issue_type'] = true;
    }
    if (array_key_exists('mergedIntoIssueId', $values)) {
      $this->_dirtyFields['merged_into_issue_id'] = true;
    }
    if (array_key_exists('mergedIntoTicketId', $values)) {
      $this->_dirtyFields['merged_into_ticket_id'] = true;
    }
    if (array_key_exists('searchMatch', $values)) {
      $this->_dirtyFields['search_match'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'issue_id',
      'contents' => $this->issueId
    ];

    $parts[] = [
      'name' => 'agentqa_ticket_id',
      'contents' => $this->agentqaTicketId
    ];

    $parts[] = [
      'name' => 'workspace_id',
      'contents' => $this->workspaceId
    ];

    $parts[] = [
      'name' => 'owner_user_id',
      'contents' => $this->ownerUserId
    ];

    $parts[] = [
      'name' => 'agent_id',
      'contents' => $this->agentId
    ];

    $parts[] = [
      'name' => 'needs_clustering',
      'contents' => $this->needsClustering ? 'true' : 'false'
    ];

    $parts[] = [
      'name' => 'title',
      'contents' => $this->title
    ];

    if ($this->issueType !== null) {
      $parts[] = [
        'name' => 'issue_type',
        'contents' => json_encode($this->issueType),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    foreach ($this->labels as $item) {
      $parts[] = [
        'name' => 'labels',
        'contents' => $item
      ];
    }

    foreach ($this->conversationIds as $item) {
      $parts[] = [
        'name' => 'conversation_ids',
        'contents' => $item
      ];
    }

    $parts[] = [
      'name' => 'first_seen_unix_secs',
      'contents' => (string) $this->firstSeenUnixSecs
    ];

    $parts[] = [
      'name' => 'last_seen_unix_secs',
      'contents' => (string) $this->lastSeenUnixSecs
    ];

    $parts[] = [
      'name' => 'qa_comment',
      'contents' => $this->qaComment
    ];

    $parts[] = [
      'name' => 'comments',
      'contents' => json_encode($this->comments),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'ticket_comments',
      'contents' => json_encode($this->ticketComments),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'turn_comments',
      'contents' => json_encode($this->turnComments),
      'headers' => ['Content-Type' => 'application/json']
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
      'name' => 'priority_changes',
      'contents' => json_encode($this->priorityChanges),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'status_changes',
      'contents' => json_encode($this->statusChanges),
      'headers' => ['Content-Type' => 'application/json']
    ];

    if ($this->mergedIntoIssueId !== null) {
      $parts[] = [
        'name' => 'merged_into_issue_id',
        'contents' => $this->mergedIntoIssueId
      ];
    }

    if ($this->mergedIntoTicketId !== null) {
      $parts[] = [
        'name' => 'merged_into_ticket_id',
        'contents' => $this->mergedIntoTicketId
      ];
    }

    $parts[] = [
      'name' => 'source',
      'contents' => $this->source
    ];

    $parts[] = [
      'name' => 'assignee_user_id',
      'contents' => $this->assigneeUserId
    ];

    $parts[] = [
      'name' => 'created_at_unix_secs',
      'contents' => (string) $this->createdAtUnixSecs
    ];

    $parts[] = [
      'name' => 'updated_at_unix_secs',
      'contents' => (string) $this->updatedAtUnixSecs
    ];

    if ($this->searchMatch !== null) {
      $parts[] = [
        'name' => 'search_match',
        'contents' => json_encode($this->searchMatch),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->comments as $item) {
      $item->validate();
    }
    foreach ($this->ticketComments as $item) {
      $item->validate();
    }
    foreach ($this->turnComments as $item) {
      $item->validate();
    }
    foreach ($this->priorityChanges as $item) {
      $item->validate();
    }
    foreach ($this->statusChanges as $item) {
      $item->validate();
    }
    $this->searchMatch?->validate();
  }
}
