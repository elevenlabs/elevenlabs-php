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
class AgentToolResponseFullPayloadStreamedEvent extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('agent_tool_response_full_payload', required: true)]
  public \ElevenLabs\Types\AgentToolResponseFullPayloadClientEventData $agentToolResponseFullPayload;

  /**
   * @var ?value-of<\ElevenLabs\Types\AgentToolResponseFullPayloadStreamedEventType>
   */
  #[JsonProperty('type')]
  public ?string $type;

  /**
   * @param array{
   *   agentToolResponseFullPayload: \ElevenLabs\Types\AgentToolResponseFullPayloadClientEventData,
   *   type?: ?value-of<\ElevenLabs\Types\AgentToolResponseFullPayloadStreamedEventType>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->agentToolResponseFullPayload = $values['agentToolResponseFullPayload'];
    $this->type = $values['type'] ?? 'agent_tool_response_full_payload';

    $this->_dirtyFields = [
      'agent_tool_response_full_payload' => true
    ];
    if (array_key_exists('type', $values)) {
      $this->_dirtyFields['type'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'agent_tool_response_full_payload',
      'contents' => json_encode($this->agentToolResponseFullPayload),
      'headers' => ['Content-Type' => 'application/json']
    ];

    if ($this->type !== null) {
      $parts[] = [
        'name' => 'type',
        'contents' => $this->type
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    $this->agentToolResponseFullPayload->validate();
  }
}
