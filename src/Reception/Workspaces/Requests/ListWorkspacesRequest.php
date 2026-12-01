<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Types\ResellerWorkspaceSort;

class ListWorkspacesRequest extends JsonSerializableType
{
  /**
   * @var ?string $cursor Pagination cursor from previous response
   */
  public ?string $cursor;

  /**
   * @var ?int $pageSize Number of workspaces per page
   */
  public ?int $pageSize;

  /**
   * @var ?string $search Case-insensitive substring of the business name
   */
  public ?string $search;

  /**
   * @var ?value-of<ResellerWorkspaceSort> $sort Order of the workspaces, newest first by default
   */
  public ?string $sort;

  /**
   * @param array{
   *   cursor?: ?string,
   *   pageSize?: ?int,
   *   search?: ?string,
   *   sort?: ?value-of<ResellerWorkspaceSort>,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->cursor = $values['cursor'] ?? null;
    $this->pageSize = $values['pageSize'] ?? null;
    $this->search = $values['search'] ?? null;
    $this->sort = $values['sort'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'cursor' => $data['cursor'] ?? null,
      'pageSize' => $data['page_size'] ?? null,
      'search' => $data['search'] ?? null,
      'sort' => $data['sort'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->cursor !== null) {
      $result['cursor'] = $this->cursor;
    }
    if ($this->pageSize !== null) {
      $result['page_size'] = $this->pageSize;
    }
    if ($this->search !== null) {
      $result['search'] = $this->search;
    }
    if ($this->sort !== null) {
      $result['sort'] = $this->sort;
    }
    return $result;
  }
}
