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
class ExportUserMemoryRequestModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * ID of the end user whose memory the agent is to export. Find it from the `user_id` your conversation initiation data sent with Find Agents User By Identity.
   */
  #[JsonProperty('user_id', required: true)]
  public string $userId;

  /**
   * @param array{
   *   userId: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->userId = $values['userId'];

    $this->_dirtyFields = [
      'user_id' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'user_id',
      'contents' => $this->userId
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
