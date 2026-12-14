<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class SubagentConfigOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\SubAgentOutput[]|null
   * Agents this agent can hand a single turn to.
   */
  #[JsonProperty('agents'), ArrayType([\ElevenLabs\Types\SubAgentOutput::class])]
  public ?array $agents;

  /**
   * Lets this agent hand a single turn to a fresh copy of itself.
   */
  #[JsonProperty('self_subagent')]
  public ?\ElevenLabs\Types\SelfSubagent $selfSubagent;

  /**
   * @var ?value-of<\ElevenLabs\Types\SubagentConfigOutputPreToolSpeech>
   * Whether the agent says a short line before it runs a sub-agent. 'force' always asks it to, 'off' never does.
   */
  #[JsonProperty('pre_tool_speech')]
  public ?string $preToolSpeech;

  /**
   * @param array{
   *   agents?: \ElevenLabs\Types\SubAgentOutput[]|null,
   *   selfSubagent?: ?\ElevenLabs\Types\SelfSubagent,
   *   preToolSpeech?: ?value-of<\ElevenLabs\Types\SubagentConfigOutputPreToolSpeech>,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->agents = $values['agents'] ?? null;
    $this->selfSubagent = $values['selfSubagent'] ?? null;
    $this->preToolSpeech = $values['preToolSpeech'] ?? null;

    if (array_key_exists('agents', $values)) {
      $this->_dirtyFields['agents'] = true;
    }
    if (array_key_exists('selfSubagent', $values)) {
      $this->_dirtyFields['self_subagent'] = true;
    }
    if (array_key_exists('preToolSpeech', $values)) {
      $this->_dirtyFields['pre_tool_speech'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->agents !== null) {
      $parts[] = [
        'name' => 'agents',
        'contents' => json_encode($this->agents),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->selfSubagent !== null) {
      $parts[] = [
        'name' => 'self_subagent',
        'contents' => json_encode($this->selfSubagent),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->preToolSpeech !== null) {
      $parts[] = [
        'name' => 'pre_tool_speech',
        'contents' => $this->preToolSpeech
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->agents ?? [] as $item) {
      $item->validate();
    }
    Validator::validateArray($this->agents, 'agents', maxItems: 10);
    $this->selfSubagent?->validate();
  }
}
