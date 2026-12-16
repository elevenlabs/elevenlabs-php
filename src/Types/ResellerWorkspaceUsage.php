<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ResellerWorkspaceUsage extends JsonSerializableType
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

  #[JsonProperty('workspace_id', required: true)]
  public string $workspaceId;

  #[JsonProperty('business_name', required: true)]
  public string $businessName;

  /**
   * @var array<string, string>|null
   * Your own key-value pairs for the workspace.
   */
  #[JsonProperty('metadata'), ArrayType(['string' => 'string'])]
  public ?array $metadata;

  /**
   * @var string[]
   * Numbers assigned to the business's receptionists now.
   */
  #[JsonProperty('phone_numbers', required: true), ArrayType(['string'])]
  public array $phoneNumbers;

  /**
   * @var \ElevenLabs\Types\ResellerReceptionistUsage[]
   * The business's totals split by receptionist.
   */
  #[
    JsonProperty('receptionists', required: true),
    ArrayType([\ElevenLabs\Types\ResellerReceptionistUsage::class])
  ]
  public array $receptionists;

  /**
   * @param array{
   *   channels: \ElevenLabs\Types\ResellerChannelUsage[],
   *   llmTokens: \ElevenLabs\Types\ResellerLlmTokenUsage[],
   *   workspaceId: string,
   *   businessName: string,
   *   phoneNumbers: string[],
   *   receptionists: \ElevenLabs\Types\ResellerReceptionistUsage[],
   *   metadata?: array<string, string>|null,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->channels = $values['channels'];
    $this->llmTokens = $values['llmTokens'];
    $this->workspaceId = $values['workspaceId'];
    $this->businessName = $values['businessName'];
    $this->metadata = $values['metadata'] ?? null;
    $this->phoneNumbers = $values['phoneNumbers'];
    $this->receptionists = $values['receptionists'];

    $this->_dirtyFields = [
      'channels' => true,
      'llm_tokens' => true,
      'workspace_id' => true,
      'business_name' => true,
      'phone_numbers' => true,
      'receptionists' => true
    ];
    if (array_key_exists('metadata', $values)) {
      $this->_dirtyFields['metadata'] = true;
    }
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
      'name' => 'workspace_id',
      'contents' => $this->workspaceId
    ];

    $parts[] = [
      'name' => 'business_name',
      'contents' => $this->businessName
    ];

    if ($this->metadata !== null) {
      $parts[] = [
        'name' => 'metadata',
        'contents' => json_encode($this->metadata),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    foreach ($this->phoneNumbers as $item) {
      $parts[] = [
        'name' => 'phone_numbers',
        'contents' => $item
      ];
    }

    $parts[] = [
      'name' => 'receptionists',
      'contents' => json_encode($this->receptionists),
      'headers' => ['Content-Type' => 'application/json']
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
    foreach ($this->receptionists as $item) {
      $item->validate();
    }
  }
}
