<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * A row in the booking details table (label + value, both block lists).
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class BookingDetailRow extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\BookingDetailRowLabelItem[]|null
   */
  #[JsonProperty('label'), ArrayType([\ElevenLabs\Types\BookingDetailRowLabelItem::class])]
  public ?array $label;

  /**
   * @var \ElevenLabs\Types\BookingDetailRowValueItem[]|null
   */
  #[JsonProperty('value'), ArrayType([\ElevenLabs\Types\BookingDetailRowValueItem::class])]
  public ?array $value;

  /**
   * @param array{
   *   label?: \ElevenLabs\Types\BookingDetailRowLabelItem[]|null,
   *   value?: \ElevenLabs\Types\BookingDetailRowValueItem[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->label = $values['label'] ?? null;
    $this->value = $values['value'] ?? null;

    if (array_key_exists('label', $values)) {
      $this->_dirtyFields['label'] = true;
    }
    if (array_key_exists('value', $values)) {
      $this->_dirtyFields['value'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->label !== null) {
      $parts[] = [
        'name' => 'label',
        'contents' => json_encode($this->label),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->value !== null) {
      $parts[] = [
        'name' => 'value',
        'contents' => json_encode($this->value),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
