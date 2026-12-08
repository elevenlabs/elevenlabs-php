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
class UpdateStateToolErrorModelOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\UpdateStateToolErrorModelOutputResultType>
   */
  #[JsonProperty('result_type', required: true)]
  public string $resultType;

  /**
   * @var value-of<\ElevenLabs\Types\UpdateStateToolErrorModelOutputStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  #[JsonProperty('error', required: true)]
  public string $error;

  /**
   * @param array{
   *   resultType: value-of<\ElevenLabs\Types\UpdateStateToolErrorModelOutputResultType>,
   *   status: value-of<\ElevenLabs\Types\UpdateStateToolErrorModelOutputStatus>,
   *   error: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->resultType = $values['resultType'];
    $this->status = $values['status'];
    $this->error = $values['error'];

    $this->_dirtyFields = [
      'result_type' => true,
      'status' => true,
      'error' => true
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
      'name' => 'error',
      'contents' => $this->error
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
