<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class BulkOperationCounts extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('total', required: true)]
  public int $total;

  #[JsonProperty('succeeded', required: true)]
  public int $succeeded;

  #[JsonProperty('failed', required: true)]
  public int $failed;

  #[JsonProperty('pending', required: true)]
  public int $pending;

  /**
   * @param array{
   *   total: int,
   *   succeeded: int,
   *   failed: int,
   *   pending: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->total = $values['total'];
    $this->succeeded = $values['succeeded'];
    $this->failed = $values['failed'];
    $this->pending = $values['pending'];

    $this->_dirtyFields = [
      'total' => true,
      'succeeded' => true,
      'failed' => true,
      'pending' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'total',
      'contents' => (string) $this->total
    ];

    $parts[] = [
      'name' => 'succeeded',
      'contents' => (string) $this->succeeded
    ];

    $parts[] = [
      'name' => 'failed',
      'contents' => (string) $this->failed
    ];

    $parts[] = [
      'name' => 'pending',
      'contents' => (string) $this->pending
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
