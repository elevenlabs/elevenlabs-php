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
class BulkOperationRowResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('row', required: true)]
  public int $row;

  /**
   * @var value-of<\ElevenLabs\Types\BulkRowStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  #[JsonProperty('workspace_id')]
  public ?string $workspaceId;

  #[JsonProperty('error')]
  public ?\ElevenLabs\Types\BulkOperationError $error;

  /**
   * @var array<string, mixed>|null
   */
  #[JsonProperty('result'), ArrayType(['string' => 'mixed'])]
  public ?array $result;

  /**
   * @param array{
   *   row: int,
   *   status: value-of<\ElevenLabs\Types\BulkRowStatus>,
   *   workspaceId?: ?string,
   *   error?: ?\ElevenLabs\Types\BulkOperationError,
   *   result?: array<string, mixed>|null,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->row = $values['row'];
    $this->status = $values['status'];
    $this->workspaceId = $values['workspaceId'] ?? null;
    $this->error = $values['error'] ?? null;
    $this->result = $values['result'] ?? null;

    $this->_dirtyFields = [
      'row' => true,
      'status' => true
    ];
    if (array_key_exists('workspaceId', $values)) {
      $this->_dirtyFields['workspace_id'] = true;
    }
    if (array_key_exists('error', $values)) {
      $this->_dirtyFields['error'] = true;
    }
    if (array_key_exists('result', $values)) {
      $this->_dirtyFields['result'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'row',
      'contents' => (string) $this->row
    ];

    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
    ];

    if ($this->workspaceId !== null) {
      $parts[] = [
        'name' => 'workspace_id',
        'contents' => $this->workspaceId
      ];
    }

    if ($this->error !== null) {
      $parts[] = [
        'name' => 'error',
        'contents' => json_encode($this->error),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->result !== null) {
      $parts[] = [
        'name' => 'result',
        'contents' => json_encode($this->result),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    $this->error?->validate();
  }
}
