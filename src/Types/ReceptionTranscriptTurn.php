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
class ReceptionTranscriptTurn extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\ReceptionTranscriptRole>
   */
  #[JsonProperty('role', required: true)]
  public string $role;

  #[JsonProperty('message', required: true)]
  public string $message;

  #[JsonProperty('time_in_call_secs', required: true)]
  public int $timeInCallSecs;

  /**
   * @param array{
   *   role: value-of<\ElevenLabs\Types\ReceptionTranscriptRole>,
   *   message: string,
   *   timeInCallSecs: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->role = $values['role'];
    $this->message = $values['message'];
    $this->timeInCallSecs = $values['timeInCallSecs'];

    $this->_dirtyFields = [
      'role' => true,
      'message' => true,
      'time_in_call_secs' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'role',
      'contents' => $this->role
    ];

    $parts[] = [
      'name' => 'message',
      'contents' => $this->message
    ];

    $parts[] = [
      'name' => 'time_in_call_secs',
      'contents' => (string) $this->timeInCallSecs
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
