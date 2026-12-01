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
class SyncSlackRequestersResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('created_count', required: true)]
  public int $createdCount;

  #[JsonProperty('existing_count', required: true)]
  public int $existingCount;

  #[JsonProperty('skipped_count', required: true)]
  public int $skippedCount;

  /**
   * @param array{
   *   createdCount: int,
   *   existingCount: int,
   *   skippedCount: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->createdCount = $values['createdCount'];
    $this->existingCount = $values['existingCount'];
    $this->skippedCount = $values['skippedCount'];

    $this->_dirtyFields = [
      'created_count' => true,
      'existing_count' => true,
      'skipped_count' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'created_count',
      'contents' => (string) $this->createdCount
    ];

    $parts[] = [
      'name' => 'existing_count',
      'contents' => (string) $this->existingCount
    ];

    $parts[] = [
      'name' => 'skipped_count',
      'contents' => (string) $this->skippedCount
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
