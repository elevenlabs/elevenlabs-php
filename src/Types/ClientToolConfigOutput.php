<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * A client tool is one that sends an event to the user's client to trigger something client side
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ClientToolConfigOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\ClientToolConfigOutputType>
   * The type of tool
   */
  #[JsonProperty('type')]
  public ?string $type;

  #[JsonProperty('name', required: true)]
  public string $name;

  /**
   * Description of when the tool should be used and what it does.
   */
  #[JsonProperty('description', required: true)]
  public string $description;

  /**
   * The maximum time in seconds to wait for the tool call to complete. Must be between 1 and 120 seconds (inclusive), or -1 to wait for the client's response indefinitely (requires expects_response).
   */
  #[JsonProperty('response_timeout_secs')]
  public ?int $responseTimeoutSecs;

  /**
   * DEPRECATED: use `interruption_mode` instead. If true, the user will not be able to interrupt the agent while this tool is running.
   */
  #[JsonProperty('disable_interruptions')]
  public ?bool $disableInterruptions;

  /**
   * @var ?value-of<\ElevenLabs\Types\ToolInterruptionMode>
   */
  #[JsonProperty('interruption_mode')]
  public ?string $interruptionMode;

  /**
   * DEPRECATED: use `pre_tool_speech` instead. If true, the agent will speak before the tool call.
   */
  #[JsonProperty('force_pre_tool_speech')]
  public ?bool $forcePreToolSpeech;

  /**
   * @var ?value-of<\ElevenLabs\Types\PreToolSpeechMode>
   */
  #[JsonProperty('pre_tool_speech')]
  public ?string $preToolSpeech;

  /**
   * @var \ElevenLabs\Types\DynamicVariableAssignment[]|null
   * Configuration for extracting values from tool responses and assigning them to dynamic variables
   */
  #[JsonProperty('assignments'), ArrayType([\ElevenLabs\Types\DynamicVariableAssignment::class])]
  public ?array $assignments;

  /**
   * @var ?value-of<\ElevenLabs\Types\ToolCallSoundType>
   * Predefined tool call sound type to play during tool execution. If not specified, no tool call sound will be played.
   */
  #[JsonProperty('tool_call_sound')]
  public ?string $toolCallSound;

  /**
   * @var ?value-of<\ElevenLabs\Types\ToolCallSoundBehavior>
   * Determines how the tool call sound should be played.
   */
  #[JsonProperty('tool_call_sound_behavior')]
  public ?string $toolCallSoundBehavior;

  /**
   * @var ?value-of<\ElevenLabs\Types\ToolErrorHandlingMode>
   * Controls how tool errors are processed before being shared with the agent.
   */
  #[JsonProperty('tool_error_handling_mode')]
  public ?string $toolErrorHandlingMode;

  /**
   * How the agent receives a result too large to keep in the conversation. With enabled true, the agent sees a preview of a large result and reads the parts it needs; webhook and API integration tools then accept responses up to 2 MiB when the conversation has read_tool_result. With enabled false, the agent always gets the whole result, and webhook and API integration responses over 256 KiB fail. When omitted or null, a new tool gets enabled true and an update keeps the stored value. A tool returned with null behaves as enabled false.
   */
  #[JsonProperty('large_result_handling')]
  public ?\ElevenLabs\Types\LargeResultHandling $largeResultHandling;

  /**
   * Schema for any parameters to pass to the client
   */
  #[JsonProperty('parameters')]
  public ?\ElevenLabs\Types\ObjectJsonSchemaPropertyOutput $parameters;

  /**
   * If true, calling this tool should block the conversation until the client responds with some response which is passed to the llm. If false then we will continue the conversation without waiting for the client to respond, this is useful to show content to a user but not block the conversation
   */
  #[JsonProperty('expects_response')]
  public ?bool $expectsResponse;

  #[JsonProperty('dynamic_variables')]
  public ?\ElevenLabs\Types\DynamicVariablesConfig $dynamicVariables;

  /**
   * @var ?value-of<\ElevenLabs\Types\ToolExecutionMode>
   */
  #[JsonProperty('execution_mode')]
  public ?string $executionMode;

  /**
   * @param array{
   *   name: string,
   *   description: string,
   *   type?: ?value-of<\ElevenLabs\Types\ClientToolConfigOutputType>,
   *   responseTimeoutSecs?: ?int,
   *   disableInterruptions?: ?bool,
   *   interruptionMode?: ?value-of<\ElevenLabs\Types\ToolInterruptionMode>,
   *   forcePreToolSpeech?: ?bool,
   *   preToolSpeech?: ?value-of<\ElevenLabs\Types\PreToolSpeechMode>,
   *   assignments?: \ElevenLabs\Types\DynamicVariableAssignment[]|null,
   *   toolCallSound?: ?value-of<\ElevenLabs\Types\ToolCallSoundType>,
   *   toolCallSoundBehavior?: ?value-of<\ElevenLabs\Types\ToolCallSoundBehavior>,
   *   toolErrorHandlingMode?: ?value-of<\ElevenLabs\Types\ToolErrorHandlingMode>,
   *   largeResultHandling?: ?\ElevenLabs\Types\LargeResultHandling,
   *   parameters?: ?\ElevenLabs\Types\ObjectJsonSchemaPropertyOutput,
   *   expectsResponse?: ?bool,
   *   dynamicVariables?: ?\ElevenLabs\Types\DynamicVariablesConfig,
   *   executionMode?: ?value-of<\ElevenLabs\Types\ToolExecutionMode>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'] ?? 'client';
    $this->name = $values['name'];
    $this->description = $values['description'];
    $this->responseTimeoutSecs = $values['responseTimeoutSecs'] ?? null;
    $this->disableInterruptions = $values['disableInterruptions'] ?? null;
    $this->interruptionMode = $values['interruptionMode'] ?? null;
    $this->forcePreToolSpeech = $values['forcePreToolSpeech'] ?? null;
    $this->preToolSpeech = $values['preToolSpeech'] ?? null;
    $this->assignments = $values['assignments'] ?? null;
    $this->toolCallSound = $values['toolCallSound'] ?? null;
    $this->toolCallSoundBehavior = $values['toolCallSoundBehavior'] ?? null;
    $this->toolErrorHandlingMode = $values['toolErrorHandlingMode'] ?? null;
    $this->largeResultHandling = $values['largeResultHandling'] ?? null;
    $this->parameters = $values['parameters'] ?? null;
    $this->expectsResponse = $values['expectsResponse'] ?? null;
    $this->dynamicVariables = $values['dynamicVariables'] ?? null;
    $this->executionMode = $values['executionMode'] ?? null;

    $this->_dirtyFields = [
      'name' => true,
      'description' => true
    ];
    if (array_key_exists('type', $values)) {
      $this->_dirtyFields['type'] = true;
    }
    if (array_key_exists('responseTimeoutSecs', $values)) {
      $this->_dirtyFields['response_timeout_secs'] = true;
    }
    if (array_key_exists('disableInterruptions', $values)) {
      $this->_dirtyFields['disable_interruptions'] = true;
    }
    if (array_key_exists('interruptionMode', $values)) {
      $this->_dirtyFields['interruption_mode'] = true;
    }
    if (array_key_exists('forcePreToolSpeech', $values)) {
      $this->_dirtyFields['force_pre_tool_speech'] = true;
    }
    if (array_key_exists('preToolSpeech', $values)) {
      $this->_dirtyFields['pre_tool_speech'] = true;
    }
    if (array_key_exists('assignments', $values)) {
      $this->_dirtyFields['assignments'] = true;
    }
    if (array_key_exists('toolCallSound', $values)) {
      $this->_dirtyFields['tool_call_sound'] = true;
    }
    if (array_key_exists('toolCallSoundBehavior', $values)) {
      $this->_dirtyFields['tool_call_sound_behavior'] = true;
    }
    if (array_key_exists('toolErrorHandlingMode', $values)) {
      $this->_dirtyFields['tool_error_handling_mode'] = true;
    }
    if (array_key_exists('largeResultHandling', $values)) {
      $this->_dirtyFields['large_result_handling'] = true;
    }
    if (array_key_exists('parameters', $values)) {
      $this->_dirtyFields['parameters'] = true;
    }
    if (array_key_exists('expectsResponse', $values)) {
      $this->_dirtyFields['expects_response'] = true;
    }
    if (array_key_exists('dynamicVariables', $values)) {
      $this->_dirtyFields['dynamic_variables'] = true;
    }
    if (array_key_exists('executionMode', $values)) {
      $this->_dirtyFields['execution_mode'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->type !== null) {
      $parts[] = [
        'name' => 'type',
        'contents' => $this->type
      ];
    }

    $parts[] = [
      'name' => 'name',
      'contents' => $this->name
    ];

    $parts[] = [
      'name' => 'description',
      'contents' => $this->description
    ];

    if ($this->responseTimeoutSecs !== null) {
      $parts[] = [
        'name' => 'response_timeout_secs',
        'contents' => (string) $this->responseTimeoutSecs
      ];
    }

    if ($this->disableInterruptions !== null) {
      $parts[] = [
        'name' => 'disable_interruptions',
        'contents' => $this->disableInterruptions ? 'true' : 'false'
      ];
    }

    if ($this->interruptionMode !== null) {
      $parts[] = [
        'name' => 'interruption_mode',
        'contents' => $this->interruptionMode
      ];
    }

    if ($this->forcePreToolSpeech !== null) {
      $parts[] = [
        'name' => 'force_pre_tool_speech',
        'contents' => $this->forcePreToolSpeech ? 'true' : 'false'
      ];
    }

    if ($this->preToolSpeech !== null) {
      $parts[] = [
        'name' => 'pre_tool_speech',
        'contents' => $this->preToolSpeech
      ];
    }

    if ($this->assignments !== null) {
      $parts[] = [
        'name' => 'assignments',
        'contents' => json_encode($this->assignments),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->toolCallSound !== null) {
      $parts[] = [
        'name' => 'tool_call_sound',
        'contents' => $this->toolCallSound
      ];
    }

    if ($this->toolCallSoundBehavior !== null) {
      $parts[] = [
        'name' => 'tool_call_sound_behavior',
        'contents' => $this->toolCallSoundBehavior
      ];
    }

    if ($this->toolErrorHandlingMode !== null) {
      $parts[] = [
        'name' => 'tool_error_handling_mode',
        'contents' => $this->toolErrorHandlingMode
      ];
    }

    if ($this->largeResultHandling !== null) {
      $parts[] = [
        'name' => 'large_result_handling',
        'contents' => json_encode($this->largeResultHandling),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->parameters !== null) {
      $parts[] = [
        'name' => 'parameters',
        'contents' => json_encode($this->parameters),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->expectsResponse !== null) {
      $parts[] = [
        'name' => 'expects_response',
        'contents' => $this->expectsResponse ? 'true' : 'false'
      ];
    }

    if ($this->dynamicVariables !== null) {
      $parts[] = [
        'name' => 'dynamic_variables',
        'contents' => json_encode($this->dynamicVariables),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->executionMode !== null) {
      $parts[] = [
        'name' => 'execution_mode',
        'contents' => $this->executionMode
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->name, 'name', minLength: 0, pattern: '^[a-zA-Z0-9_-]{1,64}$');
    Validator::validateString($this->description, 'description', minLength: 0);
    Validator::validateNumber(
      $this->responseTimeoutSecs,
      'response_timeout_secs',
      min: -1,
      max: 120
    );
    foreach ($this->assignments ?? [] as $item) {
      $item->validate();
    }
    $this->largeResultHandling?->validate();
    $this->parameters?->validate();
    $this->dynamicVariables?->validate();
  }
}
