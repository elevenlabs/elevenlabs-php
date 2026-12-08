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
class BulkOperationResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('batch_id', required: true)]
  public string $batchId;

  #[JsonProperty('operation', required: true)]
  public string $operation;

  /**
   * @var value-of<\ElevenLabs\Types\BulkOperationStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  /**
   * Why the whole batch failed, if it did.
   */
  #[JsonProperty('error')]
  public ?\ElevenLabs\Types\BulkOperationError $error;

  #[JsonProperty('counts', required: true)]
  public \ElevenLabs\Types\BulkOperationCounts $counts;

  #[JsonProperty('created_at_unix', required: true)]
  public int $createdAtUnix;

  #[JsonProperty('updated_at_unix', required: true)]
  public int $updatedAtUnix;

  #[JsonProperty('completed_at_unix')]
  public ?int $completedAtUnix;

  /**
   * @var \ElevenLabs\Types\BulkOperationRowResponse[]
   */
  #[
    JsonProperty('rows', required: true),
    ArrayType([\ElevenLabs\Types\BulkOperationRowResponse::class])
  ]
  public array $rows;

  /**
   * @param array{
   *   batchId: string,
   *   operation: string,
   *   status: value-of<\ElevenLabs\Types\BulkOperationStatus>,
   *   counts: \ElevenLabs\Types\BulkOperationCounts,
   *   createdAtUnix: int,
   *   updatedAtUnix: int,
   *   rows: \ElevenLabs\Types\BulkOperationRowResponse[],
   *   error?: ?\ElevenLabs\Types\BulkOperationError,
   *   completedAtUnix?: ?int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->batchId = $values['batchId'];
    $this->operation = $values['operation'];
    $this->status = $values['status'];
    $this->error = $values['error'] ?? null;
    $this->counts = $values['counts'];
    $this->createdAtUnix = $values['createdAtUnix'];
    $this->updatedAtUnix = $values['updatedAtUnix'];
    $this->completedAtUnix = $values['completedAtUnix'] ?? null;
    $this->rows = $values['rows'];

    $this->_dirtyFields = [
      'batch_id' => true,
      'operation' => true,
      'status' => true,
      'counts' => true,
      'created_at_unix' => true,
      'updated_at_unix' => true,
      'rows' => true
    ];
    if (array_key_exists('error', $values)) {
      $this->_dirtyFields['error'] = true;
    }
    if (array_key_exists('completedAtUnix', $values)) {
      $this->_dirtyFields['completed_at_unix'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'batch_id',
      'contents' => $this->batchId
    ];

    $parts[] = [
      'name' => 'operation',
      'contents' => $this->operation
    ];

    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
    ];

    if ($this->error !== null) {
      $parts[] = [
        'name' => 'error',
        'contents' => json_encode($this->error),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    $parts[] = [
      'name' => 'counts',
      'contents' => json_encode($this->counts),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'created_at_unix',
      'contents' => (string) $this->createdAtUnix
    ];

    $parts[] = [
      'name' => 'updated_at_unix',
      'contents' => (string) $this->updatedAtUnix
    ];

    if ($this->completedAtUnix !== null) {
      $parts[] = [
        'name' => 'completed_at_unix',
        'contents' => (string) $this->completedAtUnix
      ];
    }

    $parts[] = [
      'name' => 'rows',
      'contents' => json_encode($this->rows),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->error?->validate();
    $this->counts->validate();
    foreach ($this->rows as $item) {
      $item->validate();
    }
  }
}
