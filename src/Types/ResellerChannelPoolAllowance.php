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
class ResellerChannelPoolAllowance extends JsonSerializableType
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
  #[JsonProperty('included_units', required: true)]
  public float $includedUnits;

  /**
   * @param array{
   *   channels: array<value-of<\ElevenLabs\Types\UsageChannel>>,
   *   includedUnits: float,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->channels = $values['channels'];
    $this->includedUnits = $values['includedUnits'];

    $this->_dirtyFields = [
      'channels' => true,
      'included_units' => true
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
      'name' => 'included_units',
      'contents' => (string) $this->includedUnits
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
