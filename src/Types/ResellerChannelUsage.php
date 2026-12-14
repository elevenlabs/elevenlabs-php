<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ResellerChannelUsage extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\UsageChannel>
   */
  #[JsonProperty('channel', required: true)]
  public string $channel;

  /**
   * Minutes, or messages for chat_message.
   */
  #[JsonProperty('quantity', required: true)]
  public float $quantity;

  /**
   * @param array{
   *   channel: value-of<\ElevenLabs\Types\UsageChannel>,
   *   quantity: float,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->channel = $values['channel'];
    $this->quantity = $values['quantity'];

    $this->_dirtyFields = [
      'channel' => true,
      'quantity' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'channel',
      'contents' => $this->channel
    ];

    $parts[] = [
      'name' => 'quantity',
      'contents' => (string) $this->quantity
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
