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
class UpdateMtlsAuthRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\UpdateMtlsAuthRequestAuthType>
   */
  #[JsonProperty('auth_type')]
  public ?string $authType;

  #[JsonProperty('provider')]
  public ?string $provider;

  #[JsonProperty('client_certificate')]
  public ?string $clientCertificate;

  #[JsonProperty('client_key')]
  public ?string $clientKey;

  #[JsonProperty('ca_certificate')]
  public ?string $caCertificate;

  #[JsonProperty('key_passphrase')]
  public ?string $keyPassphrase;

  /**
   * @param array{
   *   authType?: ?value-of<\ElevenLabs\Types\UpdateMtlsAuthRequestAuthType>,
   *   provider?: ?string,
   *   clientCertificate?: ?string,
   *   clientKey?: ?string,
   *   caCertificate?: ?string,
   *   keyPassphrase?: ?string,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->authType = $values['authType'] ?? 'mtls';
    $this->provider = $values['provider'] ?? null;
    $this->clientCertificate = $values['clientCertificate'] ?? null;
    $this->clientKey = $values['clientKey'] ?? null;
    $this->caCertificate = $values['caCertificate'] ?? null;
    $this->keyPassphrase = $values['keyPassphrase'] ?? null;

    if (array_key_exists('authType', $values)) {
      $this->_dirtyFields['auth_type'] = true;
    }
    if (array_key_exists('provider', $values)) {
      $this->_dirtyFields['provider'] = true;
    }
    if (array_key_exists('clientCertificate', $values)) {
      $this->_dirtyFields['client_certificate'] = true;
    }
    if (array_key_exists('clientKey', $values)) {
      $this->_dirtyFields['client_key'] = true;
    }
    if (array_key_exists('caCertificate', $values)) {
      $this->_dirtyFields['ca_certificate'] = true;
    }
    if (array_key_exists('keyPassphrase', $values)) {
      $this->_dirtyFields['key_passphrase'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->authType !== null) {
      $parts[] = [
        'name' => 'auth_type',
        'contents' => $this->authType
      ];
    }

    if ($this->provider !== null) {
      $parts[] = [
        'name' => 'provider',
        'contents' => $this->provider
      ];
    }

    if ($this->clientCertificate !== null) {
      $parts[] = [
        'name' => 'client_certificate',
        'contents' => $this->clientCertificate
      ];
    }

    if ($this->clientKey !== null) {
      $parts[] = [
        'name' => 'client_key',
        'contents' => $this->clientKey
      ];
    }

    if ($this->caCertificate !== null) {
      $parts[] = [
        'name' => 'ca_certificate',
        'contents' => $this->caCertificate
      ];
    }

    if ($this->keyPassphrase !== null) {
      $parts[] = [
        'name' => 'key_passphrase',
        'contents' => $this->keyPassphrase
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
