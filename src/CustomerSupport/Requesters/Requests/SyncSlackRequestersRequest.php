<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Requesters\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class SyncSlackRequestersRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('integration_connection_id', required: true)]
  public string $integrationConnectionId;

  /**
   * @param array{
   *   integrationConnectionId: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->integrationConnectionId = $values['integrationConnectionId'];

    $this->_dirtyFields = [
      'integration_connection_id' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'integration_connection_id',
      'contents' => $this->integrationConnectionId
    ];

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString(
      $this->integrationConnectionId,
      'integration_connection_id',
      minLength: 1
    );
  }
}
