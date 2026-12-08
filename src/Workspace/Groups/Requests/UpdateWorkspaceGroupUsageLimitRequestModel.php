<?php

declare(strict_types=1);

namespace ElevenLabs\Workspace\Groups\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\Union;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class UpdateWorkspaceGroupUsageLimitRequestModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Monthly credit usage limit shared by the billing group. Use `unlimited` to remove the limit.
   */
  #[JsonProperty('usage_limit', required: true), Union('integer', 'string')]
  public int|string $usageLimit;

  /**
   * @param array{
   *   usageLimit: int|string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->usageLimit = $values['usageLimit'];

    $this->_dirtyFields = [
      'usage_limit' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'usage_limit',
      'contents' => json_encode($this->usageLimit),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
