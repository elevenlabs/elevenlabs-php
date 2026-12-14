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
class ReceptionResellerBillingPeriod extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('billing_cycle_id', required: true)]
  public string $billingCycleId;

  /**
   * @var ?value-of<\ElevenLabs\Types\BillingPeriod>
   * An annual term has one period per monthly allowance.
   */
  #[JsonProperty('billing_period', required: true)]
  public ?string $billingPeriod;

  #[JsonProperty('start_unix', required: true)]
  public int $startUnix;

  /**
   * When the period closed; earlier than scheduled after a tier change.
   */
  #[JsonProperty('end_unix', required: true)]
  public int $endUnix;

  /**
   * @var value-of<\ElevenLabs\Types\ReceptionGrantReason>
   * Why a period ended. Stripe values map from ``invoice.billing_reason``.
   */
  #[JsonProperty('closed_by', required: true)]
  public string $closedBy;

  #[JsonProperty('tier', required: true)]
  public \ElevenLabs\Types\ResellerPeriodTier $tier;

  #[JsonProperty('counters', required: true)]
  public \ElevenLabs\Types\ResellerPeriodCounters $counters;

  /**
   * @param array{
   *   billingCycleId: string,
   *   billingPeriod: ?value-of<\ElevenLabs\Types\BillingPeriod>,
   *   startUnix: int,
   *   endUnix: int,
   *   closedBy: value-of<\ElevenLabs\Types\ReceptionGrantReason>,
   *   tier: \ElevenLabs\Types\ResellerPeriodTier,
   *   counters: \ElevenLabs\Types\ResellerPeriodCounters,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->billingCycleId = $values['billingCycleId'];
    $this->billingPeriod = $values['billingPeriod'];
    $this->startUnix = $values['startUnix'];
    $this->endUnix = $values['endUnix'];
    $this->closedBy = $values['closedBy'];
    $this->tier = $values['tier'];
    $this->counters = $values['counters'];

    $this->_dirtyFields = [
      'billing_cycle_id' => true,
      'billing_period' => true,
      'start_unix' => true,
      'end_unix' => true,
      'closed_by' => true,
      'tier' => true,
      'counters' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'billing_cycle_id',
      'contents' => $this->billingCycleId
    ];

    $parts[] = [
      'name' => 'billing_period',
      'contents' => $this->billingPeriod
    ];

    $parts[] = [
      'name' => 'start_unix',
      'contents' => (string) $this->startUnix
    ];

    $parts[] = [
      'name' => 'end_unix',
      'contents' => (string) $this->endUnix
    ];

    $parts[] = [
      'name' => 'closed_by',
      'contents' => $this->closedBy
    ];

    $parts[] = [
      'name' => 'tier',
      'contents' => json_encode($this->tier),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'counters',
      'contents' => json_encode($this->counters),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->tier->validate();
    $this->counters->validate();
  }
}
