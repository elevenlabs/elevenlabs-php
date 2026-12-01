<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class UpdateResellerWorkspaceRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var array<string, string>|null
   * Replaces the workspace's whole metadata map; send `{}` to clear it. Omitted leaves it unchanged.
   */
  #[JsonProperty('metadata'), ArrayType(['string' => 'string'])]
  public ?array $metadata;

  /**
   * @param array{
   *   metadata?: array<string, string>|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->metadata = $values['metadata'] ?? null;

    if (array_key_exists('metadata', $values)) {
      $this->_dirtyFields['metadata'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->metadata !== null) {
      $parts[] = [
        'name' => 'metadata',
        'contents' => json_encode($this->metadata),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
