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
class ReceptionConversationDetail extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('conversation_id', required: true)]
  public string $conversationId;

  #[JsonProperty('workspace_id', required: true)]
  public string $workspaceId;

  /**
   * The receptionist that took the conversation.
   */
  #[JsonProperty('agent_id', required: true)]
  public string $agentId;

  /**
   * @var value-of<\ElevenLabs\Types\UsageChannel>
   */
  #[JsonProperty('channel', required: true)]
  public string $channel;

  /**
   * @var ?value-of<\ElevenLabs\Types\ReceptionConversationDetailDirection>
   * Null off the phone.
   */
  #[JsonProperty('direction', required: true)]
  public ?string $direction;

  /**
   * The telephony provider's id for the inbound leg, e.g. the Twilio CallSid; null off the phone.
   */
  #[JsonProperty('call_sid', required: true)]
  public ?string $callSid;

  /**
   * @var value-of<\ElevenLabs\Types\ReceptionConversationDetailStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  #[JsonProperty('start_time_unix_secs', required: true)]
  public int $startTimeUnixSecs;

  #[JsonProperty('call_duration_secs', required: true)]
  public int $callDurationSecs;

  /**
   * The conversation's usage, in the same shape as the usage API.
   */
  #[JsonProperty('usage', required: true)]
  public \ElevenLabs\Types\ReceptionConversationUsage $usage;

  #[JsonProperty('analysis', required: true)]
  public \ElevenLabs\Types\ReceptionConversationAnalysis $analysis;

  #[JsonProperty('recording_available', required: true)]
  public bool $recordingAvailable;

  /**
   * @var \ElevenLabs\Types\ReceptionTranscriptTurn[]
   */
  #[
    JsonProperty('transcript', required: true),
    ArrayType([\ElevenLabs\Types\ReceptionTranscriptTurn::class])
  ]
  public array $transcript;

  /**
   * @var \ElevenLabs\Types\ReceptionConversationCallerMessage[]
   * Messages the caller left on the conversation.
   */
  #[
    JsonProperty('messages', required: true),
    ArrayType([\ElevenLabs\Types\ReceptionConversationCallerMessage::class])
  ]
  public array $messages;

  /**
   * @var \ElevenLabs\Types\ReceptionConversationKnowledgeGap[]
   * Questions the receptionist could not answer on the conversation.
   */
  #[
    JsonProperty('knowledge_gaps', required: true),
    ArrayType([\ElevenLabs\Types\ReceptionConversationKnowledgeGap::class])
  ]
  public array $knowledgeGaps;

  /**
   * @param array{
   *   conversationId: string,
   *   workspaceId: string,
   *   agentId: string,
   *   channel: value-of<\ElevenLabs\Types\UsageChannel>,
   *   direction: ?value-of<\ElevenLabs\Types\ReceptionConversationDetailDirection>,
   *   callSid: ?string,
   *   status: value-of<\ElevenLabs\Types\ReceptionConversationDetailStatus>,
   *   startTimeUnixSecs: int,
   *   callDurationSecs: int,
   *   usage: \ElevenLabs\Types\ReceptionConversationUsage,
   *   analysis: \ElevenLabs\Types\ReceptionConversationAnalysis,
   *   recordingAvailable: bool,
   *   transcript: \ElevenLabs\Types\ReceptionTranscriptTurn[],
   *   messages: \ElevenLabs\Types\ReceptionConversationCallerMessage[],
   *   knowledgeGaps: \ElevenLabs\Types\ReceptionConversationKnowledgeGap[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->conversationId = $values['conversationId'];
    $this->workspaceId = $values['workspaceId'];
    $this->agentId = $values['agentId'];
    $this->channel = $values['channel'];
    $this->direction = $values['direction'];
    $this->callSid = $values['callSid'];
    $this->status = $values['status'];
    $this->startTimeUnixSecs = $values['startTimeUnixSecs'];
    $this->callDurationSecs = $values['callDurationSecs'];
    $this->usage = $values['usage'];
    $this->analysis = $values['analysis'];
    $this->recordingAvailable = $values['recordingAvailable'];
    $this->transcript = $values['transcript'];
    $this->messages = $values['messages'];
    $this->knowledgeGaps = $values['knowledgeGaps'];

    $this->_dirtyFields = [
      'conversation_id' => true,
      'workspace_id' => true,
      'agent_id' => true,
      'channel' => true,
      'direction' => true,
      'call_sid' => true,
      'status' => true,
      'start_time_unix_secs' => true,
      'call_duration_secs' => true,
      'usage' => true,
      'analysis' => true,
      'recording_available' => true,
      'transcript' => true,
      'messages' => true,
      'knowledge_gaps' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'conversation_id',
      'contents' => $this->conversationId
    ];

    $parts[] = [
      'name' => 'workspace_id',
      'contents' => $this->workspaceId
    ];

    $parts[] = [
      'name' => 'agent_id',
      'contents' => $this->agentId
    ];

    $parts[] = [
      'name' => 'channel',
      'contents' => $this->channel
    ];

    $parts[] = [
      'name' => 'direction',
      'contents' => $this->direction
    ];

    $parts[] = [
      'name' => 'call_sid',
      'contents' => $this->callSid
    ];

    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
    ];

    $parts[] = [
      'name' => 'start_time_unix_secs',
      'contents' => (string) $this->startTimeUnixSecs
    ];

    $parts[] = [
      'name' => 'call_duration_secs',
      'contents' => (string) $this->callDurationSecs
    ];

    $parts[] = [
      'name' => 'usage',
      'contents' => json_encode($this->usage),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'analysis',
      'contents' => json_encode($this->analysis),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'recording_available',
      'contents' => $this->recordingAvailable ? 'true' : 'false'
    ];

    $parts[] = [
      'name' => 'transcript',
      'contents' => json_encode($this->transcript),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'messages',
      'contents' => json_encode($this->messages),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'knowledge_gaps',
      'contents' => json_encode($this->knowledgeGaps),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->usage->validate();
    $this->analysis->validate();
    foreach ($this->transcript as $item) {
      $item->validate();
    }
    foreach ($this->messages as $item) {
      $item->validate();
    }
    foreach ($this->knowledgeGaps as $item) {
      $item->validate();
    }
  }
}
