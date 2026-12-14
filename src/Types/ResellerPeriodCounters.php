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
class ResellerPeriodCounters extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Null on a per-channel tier.
   */
  #[JsonProperty('credits_used', required: true)]
  public ?float $creditsUsed;

  /**
   * Credits past the allowance billed as overage; null on a per-channel tier.
   */
  #[JsonProperty('overage_credits', required: true)]
  public ?float $overageCredits;

  /**
   * @var \ElevenLabs\Types\ResellerChannelPoolCounter[]
   */
  #[
    JsonProperty('channel_pools', required: true),
    ArrayType([\ElevenLabs\Types\ResellerChannelPoolCounter::class])
  ]
  public array $channelPools;

  /**
   * @param array{
   *   creditsUsed: ?float,
   *   overageCredits: ?float,
   *   channelPools: \ElevenLabs\Types\ResellerChannelPoolCounter[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->creditsUsed = $values['creditsUsed'];
    $this->overageCredits = $values['overageCredits'];
    $this->channelPools = $values['channelPools'];

    $this->_dirtyFields = [
      'credits_used' => true,
      'overage_credits' => true,
      'channel_pools' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'credits_used',
      'contents' => (string) $this->creditsUsed
    ];

    $parts[] = [
      'name' => 'overage_credits',
      'contents' => (string) $this->overageCredits
    ];

    $parts[] = [
      'name' => 'channel_pools',
      'contents' => json_encode($this->channelPools),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->channelPools as $item) {
      $item->validate();
    }
  }
}
