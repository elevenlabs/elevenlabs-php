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
class EraseUserMemoryResponseModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * The agent remembers nothing about the user from before this time.
   */
  #[JsonProperty('erased_at_unix_secs', required: true)]
  public int $erasedAtUnixSecs;

  /**
   * Whether the agent's memory is off for this user in future conversations.
   */
  #[JsonProperty('opted_out', required: true)]
  public bool $optedOut;

  /**
   * @param array{
   *   erasedAtUnixSecs: int,
   *   optedOut: bool,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->erasedAtUnixSecs = $values['erasedAtUnixSecs'];
    $this->optedOut = $values['optedOut'];

    $this->_dirtyFields = [
      'erased_at_unix_secs' => true,
      'opted_out' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'erased_at_unix_secs',
      'contents' => (string) $this->erasedAtUnixSecs
    ];

    $parts[] = [
      'name' => 'opted_out',
      'contents' => $this->optedOut ? 'true' : 'false'
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
