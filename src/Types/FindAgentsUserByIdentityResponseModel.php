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
class FindAgentsUserByIdentityResponseModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * ID of the end user the identity belongs to.
   */
  #[JsonProperty('user_id', required: true)]
  public string $userId;

  /**
   * ID of the identity.
   */
  #[JsonProperty('identity_id', required: true)]
  public string $identityId;

  /**
   * @param array{
   *   userId: string,
   *   identityId: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->userId = $values['userId'];
    $this->identityId = $values['identityId'];

    $this->_dirtyFields = [
      'user_id' => true,
      'identity_id' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'user_id',
      'contents' => $this->userId
    ];

    $parts[] = [
      'name' => 'identity_id',
      'contents' => $this->identityId
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
