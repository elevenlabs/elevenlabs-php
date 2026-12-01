<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * Recognizes an end user the conversation established by `verification_method`.
 *
 * Fields a rule gains later narrow what it matches and default to matching
 * anything, so a stored rule keeps its meaning.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class IdentityPolicyRule extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\IdentityVerificationMethod>
   */
  #[JsonProperty('verification_method', required: true)]
  public string $verificationMethod;

  /**
   * @param array{
   *   verificationMethod: value-of<\ElevenLabs\Types\IdentityVerificationMethod>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->verificationMethod = $values['verificationMethod'];

    $this->_dirtyFields = [
      'verification_method' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'verification_method',
      'contents' => $this->verificationMethod
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
