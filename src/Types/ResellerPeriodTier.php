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
class ResellerPeriodTier extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('tier_id', required: true)]
  public string $tierId;

  #[JsonProperty('tier_name', required: true)]
  public string $tierName;

  /**
   * Credits the shared pool granted, rollover included; null on a per-channel tier.
   */
  #[JsonProperty('credits', required: true)]
  public ?float $credits;

  /**
   * @var \ElevenLabs\Types\ResellerChannelPoolAllowance[]
   * Allowances per channel; empty on a shared-pool tier.
   */
  #[
    JsonProperty('channel_pools', required: true),
    ArrayType([\ElevenLabs\Types\ResellerChannelPoolAllowance::class])
  ]
  public array $channelPools;

  /**
   * @param array{
   *   tierId: string,
   *   tierName: string,
   *   credits: ?float,
   *   channelPools: \ElevenLabs\Types\ResellerChannelPoolAllowance[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->tierId = $values['tierId'];
    $this->tierName = $values['tierName'];
    $this->credits = $values['credits'];
    $this->channelPools = $values['channelPools'];

    $this->_dirtyFields = [
      'tier_id' => true,
      'tier_name' => true,
      'credits' => true,
      'channel_pools' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'tier_id',
      'contents' => $this->tierId
    ];

    $parts[] = [
      'name' => 'tier_name',
      'contents' => $this->tierName
    ];

    $parts[] = [
      'name' => 'credits',
      'contents' => (string) $this->credits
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
