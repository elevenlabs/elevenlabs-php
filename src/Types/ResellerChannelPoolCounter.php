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
class ResellerChannelPoolCounter extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var array<value-of<\ElevenLabs\Types\UsageChannel>>
   */
  #[JsonProperty('channels', required: true), ArrayType(['string'])]
  public array $channels;

  /**
   * Minutes, or messages for chat.
   */
  #[JsonProperty('units_used', required: true)]
  public float $unitsUsed;

  /**
   * @param array{
   *   channels: array<value-of<\ElevenLabs\Types\UsageChannel>>,
   *   unitsUsed: float,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->channels = $values['channels'];
    $this->unitsUsed = $values['unitsUsed'];

    $this->_dirtyFields = [
      'channels' => true,
      'units_used' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    foreach ($this->channels as $item) {
      $parts[] = [
        'name' => 'channels',
        'contents' => $item
      ];
    }

    $parts[] = [
      'name' => 'units_used',
      'contents' => (string) $this->unitsUsed
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
