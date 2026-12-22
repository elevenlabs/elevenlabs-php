<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class PatchAgentIssueRequestModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * If provided, updates the agent issue's title. Omit to leave unchanged.
   */
  #[JsonProperty('title')]
  public ?string $title;

  /**
   * If provided, updates the agent issue's description. Omit to leave unchanged.
   */
  #[JsonProperty('qa_comment')]
  public ?string $qaComment;

  /**
   * @var ?value-of<\ElevenLabs\Types\AgentIssueStatus>
   * If provided, updates the agent issue's status. Omit to leave unchanged.
   */
  #[JsonProperty('status')]
  public ?string $status;

  /**
   * If provided, updates who is responsible for resolving this agent issue. Must be a workspace member with at least viewer access to the agent. Pass null to unassign. Omit to leave unchanged.
   */
  #[JsonProperty('assignee_user_id')]
  public ?string $assigneeUserId;

  /**
   * @var ?value-of<\ElevenLabs\Types\AgentIssuePriority>
   * If provided, updates how urgently the agent issue needs attention. Pass null to clear it. Omit to leave unchanged.
   */
  #[JsonProperty('priority')]
  public ?string $priority;

  /**
   * @var string[]|null
   * If provided, replaces the agent issue's labels with this list. Pass an empty list to remove them all. Omit to leave unchanged. Each label is trimmed and must be 1 to 50 characters; duplicates are dropped.
   */
  #[JsonProperty('labels'), ArrayType(['string'])]
  public ?array $labels;

  /**
   * @param array{
   *   title?: ?string,
   *   qaComment?: ?string,
   *   status?: ?value-of<\ElevenLabs\Types\AgentIssueStatus>,
   *   assigneeUserId?: ?string,
   *   priority?: ?value-of<\ElevenLabs\Types\AgentIssuePriority>,
   *   labels?: string[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->title = $values['title'] ?? null;
    $this->qaComment = $values['qaComment'] ?? null;
    $this->status = $values['status'] ?? null;
    $this->assigneeUserId = $values['assigneeUserId'] ?? null;
    $this->priority = $values['priority'] ?? null;
    $this->labels = $values['labels'] ?? null;

    if (array_key_exists('title', $values)) {
      $this->_dirtyFields['title'] = true;
    }
    if (array_key_exists('qaComment', $values)) {
      $this->_dirtyFields['qa_comment'] = true;
    }
    if (array_key_exists('status', $values)) {
      $this->_dirtyFields['status'] = true;
    }
    if (array_key_exists('assigneeUserId', $values)) {
      $this->_dirtyFields['assignee_user_id'] = true;
    }
    if (array_key_exists('priority', $values)) {
      $this->_dirtyFields['priority'] = true;
    }
    if (array_key_exists('labels', $values)) {
      $this->_dirtyFields['labels'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->title !== null) {
      $parts[] = [
        'name' => 'title',
        'contents' => $this->title
      ];
    }

    if ($this->qaComment !== null) {
      $parts[] = [
        'name' => 'qa_comment',
        'contents' => $this->qaComment
      ];
    }

    if ($this->status !== null) {
      $parts[] = [
        'name' => 'status',
        'contents' => $this->status
      ];
    }

    if ($this->assigneeUserId !== null) {
      $parts[] = [
        'name' => 'assignee_user_id',
        'contents' => $this->assigneeUserId
      ];
    }

    if ($this->priority !== null) {
      $parts[] = [
        'name' => 'priority',
        'contents' => $this->priority
      ];
    }

    if ($this->labels !== null) {
      foreach ($this->labels ?? [] as $item) {
        $parts[] = [
          'name' => 'labels',
          'contents' => $item
        ];
      }
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->title, 'title', minLength: 1, maxLength: 120);
    Validator::validateString($this->qaComment, 'qa_comment', minLength: 1, maxLength: 10000);
    Validator::validateArray($this->labels, 'labels', maxItems: 20);
  }
}
