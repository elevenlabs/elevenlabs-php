<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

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
class InitAck extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\InitAckType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  /**
   * @var value-of<\ElevenLabs\Types\InitAckAuthScheme>
   * Authentication scheme the Speech Engine server used to verify the inbound WebSocket upgrade ('ml-dsa-44', 'hs256', or 'none').
   */
  #[JsonProperty('auth_scheme', required: true)]
  public string $authScheme;

  /**
   * Optional name of the SDK or integration hosting the Speech Engine server.
   */
  #[JsonProperty('sdk_name')]
  public ?string $sdkName;

  /**
   * Optional version of the SDK hosting the Speech Engine server.
   */
  #[JsonProperty('sdk_version')]
  public ?string $sdkVersion;

  /**
   * @param array{
   *   type: value-of<\ElevenLabs\Types\InitAckType>,
   *   authScheme: value-of<\ElevenLabs\Types\InitAckAuthScheme>,
   *   sdkName?: ?string,
   *   sdkVersion?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'];
    $this->authScheme = $values['authScheme'];
    $this->sdkName = $values['sdkName'] ?? null;
    $this->sdkVersion = $values['sdkVersion'] ?? null;

    $this->_dirtyFields = [
      'type' => true,
      'auth_scheme' => true
    ];
    if (array_key_exists('sdkName', $values)) {
      $this->_dirtyFields['sdk_name'] = true;
    }
    if (array_key_exists('sdkVersion', $values)) {
      $this->_dirtyFields['sdk_version'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    $parts[] = [
      'name' => 'auth_scheme',
      'contents' => $this->authScheme
    ];

    if ($this->sdkName !== null) {
      $parts[] = [
        'name' => 'sdk_name',
        'contents' => $this->sdkName
      ];
    }

    if ($this->sdkVersion !== null) {
      $parts[] = [
        'name' => 'sdk_version',
        'contents' => $this->sdkVersion
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->sdkName, 'sdk_name', maxLength: 128);
    Validator::validateString($this->sdkVersion, 'sdk_version', maxLength: 64);
  }
}
