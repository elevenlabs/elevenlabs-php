<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * Public verification metadata for authenticating inbound Speech Engine connections from ElevenLabs.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class SpeechEngineUpstreamAuthConfig extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Expected JWT `iss` claim for `X-ElevenLabs-Speech-Engine-Signature` tokens minted by this stack for the workspace.
   */
  #[JsonProperty('issuer')]
  public ?string $issuer;

  /**
   * @var \ElevenLabs\Types\SpeechEnginePublicJwk[]|null
   * Active ML-DSA-44 public JWKs (RFC 9964 `kty: AKP`) used to verify the ML-DSA-44 JWT carried in the `X-ElevenLabs-Speech-Engine-Signature` header on inbound Speech Engine WebSocket connections.
   */
  #[JsonProperty('keys'), ArrayType([\ElevenLabs\Types\SpeechEnginePublicJwk::class])]
  public ?array $keys;

  /**
   * @param array{
   *   issuer?: ?string,
   *   keys?: \ElevenLabs\Types\SpeechEnginePublicJwk[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->issuer = $values['issuer'] ?? null;
    $this->keys = $values['keys'] ?? null;

    if (array_key_exists('issuer', $values)) {
      $this->_dirtyFields['issuer'] = true;
    }
    if (array_key_exists('keys', $values)) {
      $this->_dirtyFields['keys'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->issuer !== null) {
      $parts[] = [
        'name' => 'issuer',
        'contents' => $this->issuer
      ];
    }

    if ($this->keys !== null) {
      $parts[] = [
        'name' => 'keys',
        'contents' => json_encode($this->keys),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->keys ?? [] as $item) {
      $item->validate();
    }
  }
}
