<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\Usage\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class GetUsageRequest extends JsonSerializableType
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
   * @param array{
   *   startUnix: int,
   *   endUnix: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->startUnix = $values['startUnix'];
    $this->endUnix = $values['endUnix'];
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'startUnix' => $data['start_unix'],
      'endUnix' => $data['end_unix']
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
    return $result;
  }
}
