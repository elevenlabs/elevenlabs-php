<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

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
class ResellerWorkspacesUsageResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('start_unix', required: true)]
  public int $startUnix;

  #[JsonProperty('end_unix', required: true)]
  public int $endUnix;

  /**
   * @var \ElevenLabs\Types\ResellerWorkspaceUsage[]
   */
  #[
    JsonProperty('workspaces', required: true),
    ArrayType([\ElevenLabs\Types\ResellerWorkspaceUsage::class])
  ]
  public array $workspaces;

  #[JsonProperty('next_cursor')]
  public ?string $nextCursor;

  #[JsonProperty('has_more')]
  public ?bool $hasMore;

  /**
   * @param array{
   *   startUnix: int,
   *   endUnix: int,
   *   workspaces: \ElevenLabs\Types\ResellerWorkspaceUsage[],
   *   nextCursor?: ?string,
   *   hasMore?: ?bool,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->startUnix = $values['startUnix'];
    $this->endUnix = $values['endUnix'];
    $this->workspaces = $values['workspaces'];
    $this->nextCursor = $values['nextCursor'] ?? null;
    $this->hasMore = $values['hasMore'] ?? null;

    $this->_dirtyFields = [
      'start_unix' => true,
      'end_unix' => true,
      'workspaces' => true
    ];
    if (array_key_exists('nextCursor', $values)) {
      $this->_dirtyFields['next_cursor'] = true;
    }
    if (array_key_exists('hasMore', $values)) {
      $this->_dirtyFields['has_more'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'start_unix',
      'contents' => (string) $this->startUnix
    ];

    $parts[] = [
      'name' => 'end_unix',
      'contents' => (string) $this->endUnix
    ];

    $parts[] = [
      'name' => 'workspaces',
      'contents' => json_encode($this->workspaces),
      'headers' => ['Content-Type' => 'application/json']
    ];

    if ($this->nextCursor !== null) {
      $parts[] = [
        'name' => 'next_cursor',
        'contents' => $this->nextCursor
      ];
    }

    if ($this->hasMore !== null) {
      $parts[] = [
        'name' => 'has_more',
        'contents' => $this->hasMore ? 'true' : 'false'
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->workspaces as $item) {
      $item->validate();
    }
  }
}
