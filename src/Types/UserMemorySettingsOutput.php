<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * Whether an agent remembers its end users, and how much of it it carries.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class UserMemorySettingsOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Whether this agent reads and writes what it remembers about its users. User memories are for business or professional use only, and their use is covered by the ElevenLabs Data Processing Addendum. Each agent remembers its users apart: no agent reads what another learned. Memories are built from the agent's stored conversations, so a value its conversation history redaction removes is never remembered. Keeping special category data in memories requires a lawful basis and the notices and consents the DPA and the ElevenAgent Terms require; health data also requires a HIPAA BAA that permits processing it. Tell end users that the agent remembers them across conversations and give them a way to opt out; erase a user's memories with the Erase User Memory endpoint.
   */
  #[JsonProperty('enabled')]
  public ?bool $enabled;

  /**
   * @var ?value-of<\ElevenLabs\Types\UserMemoryScale>
   * How much of a user's history an agent carries into the prompt.
   */
  #[JsonProperty('scale')]
  public ?string $scale;

  /**
   * Which end users an agent feature recognizes. Each feature that acts for an end
   * user embeds its own, with its own default.
   */
  #[JsonProperty('identity_policy')]
  public ?\ElevenLabs\Types\IdentityPolicyOutput $identityPolicy;

  /**
   * @param array{
   *   enabled?: ?bool,
   *   scale?: ?value-of<\ElevenLabs\Types\UserMemoryScale>,
   *   identityPolicy?: ?\ElevenLabs\Types\IdentityPolicyOutput,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->enabled = $values['enabled'] ?? null;
    $this->scale = $values['scale'] ?? null;
    $this->identityPolicy = $values['identityPolicy'] ?? null;

    if (array_key_exists('enabled', $values)) {
      $this->_dirtyFields['enabled'] = true;
    }
    if (array_key_exists('scale', $values)) {
      $this->_dirtyFields['scale'] = true;
    }
    if (array_key_exists('identityPolicy', $values)) {
      $this->_dirtyFields['identity_policy'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->enabled !== null) {
      $parts[] = [
        'name' => 'enabled',
        'contents' => $this->enabled ? 'true' : 'false'
      ];
    }

    if ($this->scale !== null) {
      $parts[] = [
        'name' => 'scale',
        'contents' => $this->scale
      ];
    }

    if ($this->identityPolicy !== null) {
      $parts[] = [
        'name' => 'identity_policy',
        'contents' => json_encode($this->identityPolicy),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    $this->identityPolicy?->validate();
  }
}
