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
class ResellerWorkspaceSoftDeleteResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('workspace_id', required: true)]
  public string $workspaceId;

  /**
   * Always true: the workspace no longer appears in the reseller's workspace list.
   */
  #[JsonProperty('is_deleted', required: true)]
  public bool $isDeleted;

  /**
   * @param array{
   *   workspaceId: string,
   *   isDeleted: bool,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->workspaceId = $values['workspaceId'];
    $this->isDeleted = $values['isDeleted'];

    $this->_dirtyFields = [
      'workspace_id' => true,
      'is_deleted' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'workspace_id',
      'contents' => $this->workspaceId
    ];

    $parts[] = [
      'name' => 'is_deleted',
      'contents' => $this->isDeleted ? 'true' : 'false'
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
