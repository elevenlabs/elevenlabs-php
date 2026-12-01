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
class ExportUserMemoryResponseModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * ID of the agent whose memory was exported.
   */
  #[JsonProperty('agent_id', required: true)]
  public string $agentId;

  /**
   * ID of the end user the export is about.
   */
  #[JsonProperty('user_id', required: true)]
  public string $userId;

  /**
   * When the export was taken.
   */
  #[JsonProperty('exported_at_unix_secs', required: true)]
  public int $exportedAtUnixSecs;

  /**
   * @var \ElevenLabs\Types\RenderedUserMemoryEntity[]
   * Everything the agent remembers about the user, by who or what it is about, the user first. Includes what is no longer believed.
   */
  #[
    JsonProperty('entities', required: true),
    ArrayType([\ElevenLabs\Types\RenderedUserMemoryEntity::class])
  ]
  public array $entities;

  /**
   * @param array{
   *   agentId: string,
   *   userId: string,
   *   exportedAtUnixSecs: int,
   *   entities: \ElevenLabs\Types\RenderedUserMemoryEntity[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->agentId = $values['agentId'];
    $this->userId = $values['userId'];
    $this->exportedAtUnixSecs = $values['exportedAtUnixSecs'];
    $this->entities = $values['entities'];

    $this->_dirtyFields = [
      'agent_id' => true,
      'user_id' => true,
      'exported_at_unix_secs' => true,
      'entities' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'agent_id',
      'contents' => $this->agentId
    ];

    $parts[] = [
      'name' => 'user_id',
      'contents' => $this->userId
    ];

    $parts[] = [
      'name' => 'exported_at_unix_secs',
      'contents' => (string) $this->exportedAtUnixSecs
    ];

    $parts[] = [
      'name' => 'entities',
      'contents' => json_encode($this->entities),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->entities as $item) {
      $item->validate();
    }
  }
}
