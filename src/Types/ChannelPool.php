<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * An allowance; each of its channels draws one unit per minute or message.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ChannelPool extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var array<value-of<\ElevenLabs\Types\UsageChannel>>
   */
  #[JsonProperty('channels', required: true), ArrayType(['string'])]
  public array $channels;

  /**
   * Minutes for voice pools, messages for chat.
   */
  #[JsonProperty('included_units', required: true)]
  public float $includedUnits;

  /**
   * Shown per minute or message past the allowance; never billed by us. Null for a hard cap.
   */
  #[JsonProperty('overage_price_per_unit_usd')]
  public ?float $overagePricePerUnitUsd;

  /**
   * @param array{
   *   channels: array<value-of<\ElevenLabs\Types\UsageChannel>>,
   *   includedUnits: float,
   *   overagePricePerUnitUsd?: ?float,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->channels = $values['channels'];
    $this->includedUnits = $values['includedUnits'];
    $this->overagePricePerUnitUsd = $values['overagePricePerUnitUsd'] ?? null;

    $this->_dirtyFields = [
      'channels' => true,
      'included_units' => true
    ];
    if (array_key_exists('overagePricePerUnitUsd', $values)) {
      $this->_dirtyFields['overage_price_per_unit_usd'] = true;
    }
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

    if ($this->overagePricePerUnitUsd !== null) {
      $parts[] = [
        'name' => 'overage_price_per_unit_usd',
        'contents' => (string) $this->overagePricePerUnitUsd
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateNumber($this->includedUnits, 'included_units', min: 0);
    Validator::validateNumber($this->overagePricePerUnitUsd, 'overage_price_per_unit_usd', min: 0);
  }
}
