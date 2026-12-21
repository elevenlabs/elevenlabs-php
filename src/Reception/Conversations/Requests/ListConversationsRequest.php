<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Conversations\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class ListConversationsRequest extends JsonSerializableType
{
  /**
   * @var ?string $agentId Only this receptionist's conversations
   */
  public ?string $agentId;

  /**
   * @var ?string $cursor Pagination cursor from previous response
   */
  public ?string $cursor;

  /**
   * @var ?int $pageSize Number of conversations per page
   */
  public ?int $pageSize;

  /**
   * @var ?int $callStartAfterUnix Only conversations that started after this Unix time
   */
  public ?int $callStartAfterUnix;

  /**
   * @var ?int $callStartBeforeUnix Only conversations that started before this Unix time
   */
  public ?int $callStartBeforeUnix;

  /**
   * @var string $xiWorkspaceId The customer workspace a reseller's API key acts on.
   */
  public string $xiWorkspaceId;

  /**
   * @param array{
   *   agentId?: ?string,
   *   cursor?: ?string,
   *   pageSize?: ?int,
   *   callStartAfterUnix?: ?int,
   *   callStartBeforeUnix?: ?int,
   *   xiWorkspaceId: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->agentId = $values['agentId'] ?? null;
    $this->cursor = $values['cursor'] ?? null;
    $this->pageSize = $values['pageSize'] ?? null;
    $this->callStartAfterUnix = $values['callStartAfterUnix'] ?? null;
    $this->callStartBeforeUnix = $values['callStartBeforeUnix'] ?? null;
    $this->xiWorkspaceId = $values['xiWorkspaceId'];
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'agentId' => $data['agent_id'] ?? null,
      'cursor' => $data['cursor'] ?? null,
      'pageSize' => $data['page_size'] ?? null,
      'callStartAfterUnix' => $data['call_start_after_unix'] ?? null,
      'callStartBeforeUnix' => $data['call_start_before_unix'] ?? null,
      'xiWorkspaceId' => $data['xi-workspace-id']
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->agentId !== null) {
      $result['agent_id'] = $this->agentId;
    }
    if ($this->cursor !== null) {
      $result['cursor'] = $this->cursor;
    }
    if ($this->pageSize !== null) {
      $result['page_size'] = $this->pageSize;
    }
    if ($this->callStartAfterUnix !== null) {
      $result['call_start_after_unix'] = $this->callStartAfterUnix;
    }
    if ($this->callStartBeforeUnix !== null) {
      $result['call_start_before_unix'] = $this->callStartBeforeUnix;
    }
    $result['xi-workspace-id'] = $this->xiWorkspaceId;
    return $result;
  }
}
