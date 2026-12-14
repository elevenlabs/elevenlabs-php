<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * RFC 9964 public AKP JWK for verifying upstream Speech Engine ML-DSA-44 JWTs.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class SpeechEnginePublicJwk extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Key identifier matching the JWT header `kid`.
   */
  #[JsonProperty('kid', required: true)]
  public string $kid;

  /**
   * @var ?value-of<\ElevenLabs\Types\SpeechEnginePublicJwkKty>
   * JSON Web Key type (RFC 9964 Algorithm Key Pair).
   */
  #[JsonProperty('kty')]
  public ?string $kty;

  /**
   * @var ?value-of<\ElevenLabs\Types\SpeechEnginePublicJwkAlg>
   * JWT signing algorithm (NIST FIPS 204 / RFC 9964).
   */
  #[JsonProperty('alg')]
  public ?string $alg;

  /**
   * @var ?value-of<\ElevenLabs\Types\SpeechEnginePublicJwkUse>
   * Public key use.
   */
  #[JsonProperty('use')]
  public ?string $use;

  /**
   * Base64url-encoded 1,312-byte ML-DSA-44 public key (NIST FIPS 204 / RFC 9964).
   */
  #[JsonProperty('pub', required: true)]
  public string $pub;

  /**
   * @param array{
   *   kid: string,
   *   pub: string,
   *   kty?: ?value-of<\ElevenLabs\Types\SpeechEnginePublicJwkKty>,
   *   alg?: ?value-of<\ElevenLabs\Types\SpeechEnginePublicJwkAlg>,
   *   use?: ?value-of<\ElevenLabs\Types\SpeechEnginePublicJwkUse>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->kid = $values['kid'];
    $this->kty = $values['kty'] ?? 'AKP';
    $this->alg = $values['alg'] ?? 'ML-DSA-44';
    $this->use = $values['use'] ?? 'sig';
    $this->pub = $values['pub'];

    $this->_dirtyFields = [
      'kid' => true,
      'pub' => true
    ];
    if (array_key_exists('kty', $values)) {
      $this->_dirtyFields['kty'] = true;
    }
    if (array_key_exists('alg', $values)) {
      $this->_dirtyFields['alg'] = true;
    }
    if (array_key_exists('use', $values)) {
      $this->_dirtyFields['use'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'kid',
      'contents' => $this->kid
    ];

    if ($this->kty !== null) {
      $parts[] = [
        'name' => 'kty',
        'contents' => $this->kty
      ];
    }

    if ($this->alg !== null) {
      $parts[] = [
        'name' => 'alg',
        'contents' => $this->alg
      ];
    }

    if ($this->use !== null) {
      $parts[] = [
        'name' => 'use',
        'contents' => $this->use
      ];
    }

    $parts[] = [
      'name' => 'pub',
      'contents' => $this->pub
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
