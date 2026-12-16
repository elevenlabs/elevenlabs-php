<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * End the call when the agent detects a voicemail greeting instead of a human.
 *
 * The agent can leave a spoken message before hanging up, run a saved tool
 * after the call ends, do both, or do neither.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class VoicemailDetectionToolConfig extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\VoicemailDetectionToolConfigSystemToolType>
   */
  #[JsonProperty('system_tool_type')]
  public ?string $systemToolType;

  /**
   * Optional message to leave on voicemail when detected. If not provided, the call will end immediately when voicemail is detected. Supports dynamic variables (e.g., {{system__time}}, {{system__call_duration_secs}}, {{custom_variable}}).
   */
  #[JsonProperty('voicemail_message')]
  public ?string $voicemailMessage;

  /**
   * ID of an existing workspace webhook, integration webhook, or code tool. Set this on the agent, not a workflow node. When voicemail is detected, the agent collects the tool's inputs and runs it after the call ends, even if no voicemail_message is set. For example, select a tool that sends the recipient a WhatsApp message. Set to null for no follow-up. The tool does not run in simulations or in workspaces that require PCI compliance.
   */
  #[JsonProperty('follow_up_tool_id')]
  public ?string $followUpToolId;

  /**
   * @param array{
   *   systemToolType?: ?value-of<\ElevenLabs\Types\VoicemailDetectionToolConfigSystemToolType>,
   *   voicemailMessage?: ?string,
   *   followUpToolId?: ?string,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->systemToolType = $values['systemToolType'] ?? 'voicemail_detection';
    $this->voicemailMessage = $values['voicemailMessage'] ?? null;
    $this->followUpToolId = $values['followUpToolId'] ?? null;

    if (array_key_exists('systemToolType', $values)) {
      $this->_dirtyFields['system_tool_type'] = true;
    }
    if (array_key_exists('voicemailMessage', $values)) {
      $this->_dirtyFields['voicemail_message'] = true;
    }
    if (array_key_exists('followUpToolId', $values)) {
      $this->_dirtyFields['follow_up_tool_id'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->systemToolType !== null) {
      $parts[] = [
        'name' => 'system_tool_type',
        'contents' => $this->systemToolType
      ];
    }

    if ($this->voicemailMessage !== null) {
      $parts[] = [
        'name' => 'voicemail_message',
        'contents' => $this->voicemailMessage
      ];
    }

    if ($this->followUpToolId !== null) {
      $parts[] = [
        'name' => 'follow_up_tool_id',
        'contents' => $this->followUpToolId
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
