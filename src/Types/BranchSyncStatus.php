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
class BranchSyncStatus extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * ID of the branch this branch is kept in sync with: while `auto_rebase` is on, its new versions are pulled in automatically and commit counts compare against it. The main branch unless another was chosen. While the chosen branch is archived this still names it, and main is used in its place.
   */
  #[JsonProperty('branch_id', required: true)]
  public string $branchId;

  /**
   * Latest automatic attempt to pull the synced branch's new versions in, run after each of them. Null when none has run since sync was turned on.
   */
  #[JsonProperty('last_attempt')]
  public ?\ElevenLabs\Types\AutoRebaseAttempt $lastAttempt;

  /**
   * @param array{
   *   branchId: string,
   *   lastAttempt?: ?\ElevenLabs\Types\AutoRebaseAttempt,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->branchId = $values['branchId'];
    $this->lastAttempt = $values['lastAttempt'] ?? null;

    $this->_dirtyFields = [
      'branch_id' => true
    ];
    if (array_key_exists('lastAttempt', $values)) {
      $this->_dirtyFields['last_attempt'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'branch_id',
      'contents' => $this->branchId
    ];

    if ($this->lastAttempt !== null) {
      $parts[] = [
        'name' => 'last_attempt',
        'contents' => json_encode($this->lastAttempt),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    $this->lastAttempt?->validate();
  }
}
