<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The conversation's usage, in the same shape as the usage API.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ReceptionConversationUsage extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\ResellerChannelUsage[]
   */
  #[
    JsonProperty('channels', required: true),
    ArrayType([\ElevenLabs\Types\ResellerChannelUsage::class])
  ]
  public array $channels;

  /**
   * @var \ElevenLabs\Types\ResellerLlmTokenUsage[]
   */
  #[
    JsonProperty('llm_tokens', required: true),
    ArrayType([\ElevenLabs\Types\ResellerLlmTokenUsage::class])
  ]
  public array $llmTokens;

  /**
   * @var ?value-of<\ElevenLabs\Types\ReceptionUsageState>
   * Where the usage stood against the plan's allowance; null when the conversation drew nothing or ended before this was recorded.
   */
  #[JsonProperty('state', required: true)]
  public ?string $state;

  /**
   * @param array{
   *   channels: \ElevenLabs\Types\ResellerChannelUsage[],
   *   llmTokens: \ElevenLabs\Types\ResellerLlmTokenUsage[],
   *   state: ?value-of<\ElevenLabs\Types\ReceptionUsageState>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->channels = $values['channels'];
    $this->llmTokens = $values['llmTokens'];
    $this->state = $values['state'];

    $this->_dirtyFields = [
      'channels' => true,
      'llm_tokens' => true,
      'state' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'channels',
      'contents' => json_encode($this->channels),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'llm_tokens',
      'contents' => json_encode($this->llmTokens),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'state',
      'contents' => $this->state
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->channels as $item) {
      $item->validate();
    }
    foreach ($this->llmTokens as $item) {
      $item->validate();
    }
  }
}
