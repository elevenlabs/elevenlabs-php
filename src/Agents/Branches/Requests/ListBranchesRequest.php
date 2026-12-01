<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\Branches\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class ListBranchesRequest extends JsonSerializableType
{
  /**
   * @var ?bool $includeArchived Whether archived branches should be included
   */
  public ?bool $includeArchived;

  /**
   * @var ?int $limit How many results at most should be returned
   */
  public ?int $limit;

  /**
   * @var ?int $page Page number, starting at 1. Each page holds up to `limit` branches, and `meta.total` in the response is the number of branches across all pages.
   */
  public ?int $page;

  /**
   * @var ?bool $includeCommitStatus Whether to compute how far each branch has diverged from its base branch: the branch it was created from, or the branch it is kept in sync with while `auto_rebase` is on (commits_ahead/commits_behind). This walks the version DAG of every branch, so it is slow on agents with long histories and is off by default, leaving those fields null.
   */
  public ?bool $includeCommitStatus;

  /**
   * @param array{
   *   includeArchived?: ?bool,
   *   limit?: ?int,
   *   page?: ?int,
   *   includeCommitStatus?: ?bool,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->includeArchived = $values['includeArchived'] ?? null;
    $this->limit = $values['limit'] ?? null;
    $this->page = $values['page'] ?? null;
    $this->includeCommitStatus = $values['includeCommitStatus'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'includeArchived' => $data['include_archived'] ?? null,
      'limit' => $data['limit'] ?? null,
      'page' => $data['page'] ?? null,
      'includeCommitStatus' => $data['include_commit_status'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->includeArchived !== null) {
      $result['include_archived'] = $this->includeArchived;
    }
    if ($this->limit !== null) {
      $result['limit'] = $this->limit;
    }
    if ($this->page !== null) {
      $result['page'] = $this->page;
    }
    if ($this->includeCommitStatus !== null) {
      $result['include_commit_status'] = $this->includeCommitStatus;
    }
    return $result;
  }
}
