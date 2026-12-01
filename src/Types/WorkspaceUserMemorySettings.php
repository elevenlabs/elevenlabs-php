<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Utils\Validator;

/**
 * Workspace-wide user memory policy, applied to the memory of every agent in it.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class WorkspaceUserMemorySettings extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Days to retain a user's memories after their last conversation with an agent that has user memory on. None means the system default (365). A change applies to each user from their next such conversation. Unlimited retention is not expressible. Only a workspace admin can change it.
   */
  #[JsonProperty('retention_days')]
  public ?int $retentionDays;

  /**
   * @param array{
   *   retentionDays?: ?int,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->retentionDays = $values['retentionDays'] ?? null;

    if (array_key_exists('retentionDays', $values)) {
      $this->_dirtyFields['retention_days'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->retentionDays !== null) {
      $parts[] = [
        'name' => 'retention_days',
        'contents' => (string) $this->retentionDays
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateNumber($this->retentionDays, 'retention_days', max: 3650);
  }
}
