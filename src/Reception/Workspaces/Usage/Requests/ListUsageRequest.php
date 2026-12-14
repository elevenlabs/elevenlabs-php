<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\Usage\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class ListUsageRequest extends JsonSerializableType
{
  /**
   * @var int $startUnix Start of the usage window, inclusive
   */
  public int $startUnix;

  /**
   * @var int $endUnix End of the usage window, exclusive
   */
  public int $endUnix;

  /**
   * @var ?string $cursor Pagination cursor from previous response
   */
  public ?string $cursor;

  /**
   * @var ?int $pageSize Number of workspaces per page
   */
  public ?int $pageSize;

  /**
   * @param array{
   *   startUnix: int,
   *   endUnix: int,
   *   cursor?: ?string,
   *   pageSize?: ?int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->startUnix = $values['startUnix'];
    $this->endUnix = $values['endUnix'];
    $this->cursor = $values['cursor'] ?? null;
    $this->pageSize = $values['pageSize'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'startUnix' => $data['start_unix'],
      'endUnix' => $data['end_unix'],
      'cursor' => $data['cursor'] ?? null,
      'pageSize' => $data['page_size'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    $result['start_unix'] = $this->startUnix;
    $result['end_unix'] = $this->endUnix;
    if ($this->cursor !== null) {
      $result['cursor'] = $this->cursor;
    }
    if ($this->pageSize !== null) {
      $result['page_size'] = $this->pageSize;
    }
    return $result;
  }
}
