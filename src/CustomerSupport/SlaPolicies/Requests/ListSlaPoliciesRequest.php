<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\SlaPolicies\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class ListSlaPoliciesRequest extends JsonSerializableType
{
  /**
   * @var ?bool $includeArchived Whether to include archived SLA policies.
   */
  public ?bool $includeArchived;

  /**
   * @var ?int $pageSize Number of ticket SLA policies to return.
   */
  public ?int $pageSize;

  /**
   * @var ?string $cursor Used for fetching next page. Cursor is returned in the response.
   */
  public ?string $cursor;

  /**
   * @param array{
   *   includeArchived?: ?bool,
   *   pageSize?: ?int,
   *   cursor?: ?string,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->includeArchived = $values['includeArchived'] ?? null;
    $this->pageSize = $values['pageSize'] ?? null;
    $this->cursor = $values['cursor'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'includeArchived' => $data['include_archived'] ?? null,
      'pageSize' => $data['page_size'] ?? null,
      'cursor' => $data['cursor'] ?? null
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
    if ($this->pageSize !== null) {
      $result['page_size'] = $this->pageSize;
    }
    if ($this->cursor !== null) {
      $result['cursor'] = $this->cursor;
    }
    return $result;
  }
}
