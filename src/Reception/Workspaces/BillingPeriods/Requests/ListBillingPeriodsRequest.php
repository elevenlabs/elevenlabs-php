<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\BillingPeriods\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class ListBillingPeriodsRequest extends JsonSerializableType
{
  /**
   * @var ?int $periods The latest N closed periods per workspace. Give this or `ended_after_unix`
   */
  public ?int $periods;

  /**
   * @var ?int $endedAfterUnix Closed periods that ended at or after this time, at most 366 days ago. Give this or `periods`
   */
  public ?int $endedAfterUnix;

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
   *   periods?: ?int,
   *   endedAfterUnix?: ?int,
   *   cursor?: ?string,
   *   pageSize?: ?int,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->periods = $values['periods'] ?? null;
    $this->endedAfterUnix = $values['endedAfterUnix'] ?? null;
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
      'periods' => $data['periods'] ?? null,
      'endedAfterUnix' => $data['ended_after_unix'] ?? null,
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
    if ($this->periods !== null) {
      $result['periods'] = $this->periods;
    }
    if ($this->endedAfterUnix !== null) {
      $result['ended_after_unix'] = $this->endedAfterUnix;
    }
    if ($this->cursor !== null) {
      $result['cursor'] = $this->cursor;
    }
    if ($this->pageSize !== null) {
      $result['page_size'] = $this->pageSize;
    }
    return $result;
  }
}
