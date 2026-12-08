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
class McpToolCallClientEventFailureData extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('service_id', required: true)]
  public string $serviceId;

  #[JsonProperty('tool_call_id', required: true)]
  public string $toolCallId;

  #[JsonProperty('tool_name', required: true)]
  public string $toolName;

  #[JsonProperty('tool_description')]
  public ?string $toolDescription;

  /**
   * @var array<string, mixed>
   */
  #[JsonProperty('parameters', required: true), ArrayType(['string' => 'mixed'])]
  public array $parameters;

  #[JsonProperty('timestamp')]
  public ?string $timestamp;

  /**
   * @var value-of<\ElevenLabs\Types\McpToolCallClientEventFailureDataState>
   */
  #[JsonProperty('state', required: true)]
  public string $state;

  #[JsonProperty('error_message', required: true)]
  public string $errorMessage;

  /**
   * @param array{
   *   serviceId: string,
   *   toolCallId: string,
   *   toolName: string,
   *   parameters: array<string, mixed>,
   *   state: value-of<\ElevenLabs\Types\McpToolCallClientEventFailureDataState>,
   *   errorMessage: string,
   *   toolDescription?: ?string,
   *   timestamp?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->serviceId = $values['serviceId'];
    $this->toolCallId = $values['toolCallId'];
    $this->toolName = $values['toolName'];
    $this->toolDescription = $values['toolDescription'] ?? null;
    $this->parameters = $values['parameters'];
    $this->timestamp = $values['timestamp'] ?? null;
    $this->state = $values['state'];
    $this->errorMessage = $values['errorMessage'];

    $this->_dirtyFields = [
      'service_id' => true,
      'tool_call_id' => true,
      'tool_name' => true,
      'parameters' => true,
      'state' => true,
      'error_message' => true
    ];
    if (array_key_exists('toolDescription', $values)) {
      $this->_dirtyFields['tool_description'] = true;
    }
    if (array_key_exists('timestamp', $values)) {
      $this->_dirtyFields['timestamp'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'service_id',
      'contents' => $this->serviceId
    ];

    $parts[] = [
      'name' => 'tool_call_id',
      'contents' => $this->toolCallId
    ];

    $parts[] = [
      'name' => 'tool_name',
      'contents' => $this->toolName
    ];

    if ($this->toolDescription !== null) {
      $parts[] = [
        'name' => 'tool_description',
        'contents' => $this->toolDescription
      ];
    }

    $parts[] = [
      'name' => 'parameters',
      'contents' => json_encode($this->parameters),
      'headers' => ['Content-Type' => 'application/json']
    ];

    if ($this->timestamp !== null) {
      $parts[] = [
        'name' => 'timestamp',
        'contents' => $this->timestamp
      ];
    }

    $parts[] = [
      'name' => 'state',
      'contents' => $this->state
    ];

    $parts[] = [
      'name' => 'error_message',
      'contents' => $this->errorMessage
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
