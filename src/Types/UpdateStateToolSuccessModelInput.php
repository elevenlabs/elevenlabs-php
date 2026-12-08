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
class UpdateStateToolSuccessModelInput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelInputResultType>
   */
  #[JsonProperty('result_type')]
  public ?string $resultType;

  /**
   * @var ?value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelInputStatus>
   */
  #[JsonProperty('status')]
  public ?string $status;

  /**
   * @var array<string, mixed>|null
   */
  #[JsonProperty('updates'), ArrayType(['string' => 'mixed'])]
  public ?array $updates;

  /**
   * @param array{
   *   resultType?: ?value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelInputResultType>,
   *   status?: ?value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelInputStatus>,
   *   updates?: array<string, mixed>|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->resultType = $values['resultType'] ?? 'update_state_success';
    $this->status = $values['status'] ?? 'success';
    $this->updates = $values['updates'] ?? null;

    if (array_key_exists('resultType', $values)) {
      $this->_dirtyFields['result_type'] = true;
    }
    if (array_key_exists('status', $values)) {
      $this->_dirtyFields['status'] = true;
    }
    if (array_key_exists('updates', $values)) {
      $this->_dirtyFields['updates'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->resultType !== null) {
      $parts[] = [
        'name' => 'result_type',
        'contents' => $this->resultType
      ];
    }

    if ($this->status !== null) {
      $parts[] = [
        'name' => 'status',
        'contents' => $this->status
      ];
    }

    if ($this->updates !== null) {
      $parts[] = [
        'name' => 'updates',
        'contents' => json_encode($this->updates),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
