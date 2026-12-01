<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * Which end users an agent feature recognizes. Each feature that acts for an end
 * user embeds its own, with its own default.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class IdentityPolicyOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\IdentityPolicyRule[]
   * The end user is recognized when any rule matches. `workspace_asserted`: ids your backend sends through the API, your webhooks or your own app. `challenge_verified`: identities the user proved through a challenge. `provider_asserted`: platform-provided ids, the account a user messages from as the platform (Slack, WhatsApp, Telegram) reports it; ElevenLabs does not verify who uses the account. `unverified`: identities nobody verified, such as a caller's phone number, which can be spoofed.
   */
  #[JsonProperty('rules', required: true), ArrayType([\ElevenLabs\Types\IdentityPolicyRule::class])]
  public array $rules;

  /**
   * @param array{
   *   rules: \ElevenLabs\Types\IdentityPolicyRule[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->rules = $values['rules'];

    $this->_dirtyFields = [
      'rules' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'rules',
      'contents' => json_encode($this->rules),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->rules as $item) {
      $item->validate();
    }
    Validator::validateArray($this->rules, 'rules', minItems: 1);
  }
}
