<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\UserMemory\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class EraseUserMemoryRequestModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * ID of the end user whose memory the agent is to erase. Find it from the `user_id` your conversation initiation data sent with Find Agents User By Identity.
   */
  #[JsonProperty('user_id', required: true)]
  public string $userId;

  /**
   * True turns the agent's memory off for this user in future conversations, false turns it back on. Left out, the user's current setting is kept.
   */
  #[JsonProperty('opt_out')]
  public ?bool $optOut;

  /**
   * @param array{
   *   userId: string,
   *   optOut?: ?bool,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->userId = $values['userId'];
    $this->optOut = $values['optOut'] ?? null;

    $this->_dirtyFields = [
      'user_id' => true
    ];
    if (array_key_exists('optOut', $values)) {
      $this->_dirtyFields['opt_out'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'user_id',
      'contents' => $this->userId
    ];

    if ($this->optOut !== null) {
      $parts[] = [
        'name' => 'opt_out',
        'contents' => $this->optOut ? 'true' : 'false'
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
