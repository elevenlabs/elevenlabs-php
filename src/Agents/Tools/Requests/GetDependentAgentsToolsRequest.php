<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\Tools\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class GetDependentAgentsToolsRequest extends JsonSerializableType
{
  /**
   * @var ?string $cursor Used for fetching next page. Cursor is returned in the response.
   */
  public ?string $cursor;

  /**
   * @var ?int $pageSize How many documents to return at maximum. Can not exceed 100, defaults to 30.
   */
  public ?int $pageSize;

  /**
   * @var ?bool $includeBranches Whether to also return the branches that reference this tool. Set this to false for a faster response if you only need the agents.
   */
  public ?bool $includeBranches;

  /**
   * @param array{
   *   cursor?: ?string,
   *   pageSize?: ?int,
   *   includeBranches?: ?bool,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->cursor = $values['cursor'] ?? null;
    $this->pageSize = $values['pageSize'] ?? null;
    $this->includeBranches = $values['includeBranches'] ?? null;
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
      'includeBranches' => $data['include_branches'] ?? null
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
    if ($this->includeBranches !== null) {
      $result['include_branches'] = $this->includeBranches;
    }
    return $result;
  }
}
