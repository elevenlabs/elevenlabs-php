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
class UpdateStateToolSuccessModelOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelOutputResultType>
   */
  #[JsonProperty('result_type', required: true)]
  public string $resultType;

  /**
   * @var value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelOutputStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  /**
   * @var array<string, mixed>
   */
  #[JsonProperty('updates', required: true), ArrayType(['string' => 'mixed'])]
  public array $updates;

  /**
   * @param array{
   *   resultType: value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelOutputResultType>,
   *   status: value-of<\ElevenLabs\Types\UpdateStateToolSuccessModelOutputStatus>,
   *   updates: array<string, mixed>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->resultType = $values['resultType'];
    $this->status = $values['status'];
    $this->updates = $values['updates'];

    $this->_dirtyFields = [
      'result_type' => true,
      'status' => true,
      'updates' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'result_type',
      'contents' => $this->resultType
    ];

    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
    ];

    $parts[] = [
      'name' => 'updates',
      'contents' => json_encode($this->updates),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
