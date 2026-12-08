<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\BulkOperations\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class CreateBulkOperationRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Which bulk operation each row runs.
   */
  #[JsonProperty('operation', required: true)]
  public string $operation;

  /**
   * Client-generated key for this batch. Submitting the same key and rows again returns the batch already started; the same key with other rows gets 400 `idempotency_key_reused`.
   */
  #[JsonProperty('idempotency_key', required: true)]
  public string $idempotencyKey;

  /**
   * @var array<string, mixed>[]
   * Every row is checked before any runs: one invalid row refuses the batch with a 400 listing each row's problem.
   */
  #[JsonProperty('rows', required: true), ArrayType([['string' => 'mixed']])]
  public array $rows;

  /**
   * @param array{
   *   operation: string,
   *   idempotencyKey: string,
   *   rows: array<string, mixed>[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->operation = $values['operation'];
    $this->idempotencyKey = $values['idempotencyKey'];
    $this->rows = $values['rows'];

    $this->_dirtyFields = [
      'operation' => true,
      'idempotency_key' => true,
      'rows' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'operation',
      'contents' => $this->operation
    ];

    $parts[] = [
      'name' => 'idempotency_key',
      'contents' => $this->idempotencyKey
    ];

    $parts[] = [
      'name' => 'rows',
      'contents' => json_encode($this->rows),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString(
      $this->idempotencyKey,
      'idempotency_key',
      minLength: 1,
      maxLength: 255
    );
    Validator::validateArray($this->rows, 'rows', minItems: 1, maxItems: 250);
  }
}
