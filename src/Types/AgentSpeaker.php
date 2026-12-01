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
class AgentSpeaker extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('agent_speaker_event', required: true)]
  public \ElevenLabs\Types\AgentSpeakerAgentSpeakerEvent $agentSpeakerEvent;

  /**
   * @var ?value-of<\ElevenLabs\Types\AgentSpeakerType>
   */
  #[JsonProperty('type')]
  public ?string $type;

  /**
   * @param array{
   *   agentSpeakerEvent: \ElevenLabs\Types\AgentSpeakerAgentSpeakerEvent,
   *   type?: ?value-of<\ElevenLabs\Types\AgentSpeakerType>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->agentSpeakerEvent = $values['agentSpeakerEvent'];
    $this->type = $values['type'] ?? 'agent_speaker';

    $this->_dirtyFields = [
      'agent_speaker_event' => true
    ];
    if (array_key_exists('type', $values)) {
      $this->_dirtyFields['type'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'agent_speaker_event',
      'contents' => json_encode($this->agentSpeakerEvent),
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
    $this->agentSpeakerEvent->validate();
  }
}
