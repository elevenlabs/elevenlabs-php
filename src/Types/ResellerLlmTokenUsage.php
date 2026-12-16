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
class ResellerLlmTokenUsage extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\LlmChargeType>
   */
  #[JsonProperty('charge_type', required: true)]
  public string $chargeType;

  /**
   * @var ?value-of<\ElevenLabs\Types\Llm>
   * The LLM, as on your usage invoice; null for resellers not billed per model.
   */
  #[JsonProperty('model', required: true)]
  public ?string $model;

  /**
   * Tokens.
   */
  #[JsonProperty('quantity', required: true)]
  public float $quantity;

  /**
   * @param array{
   *   chargeType: value-of<\ElevenLabs\Types\LlmChargeType>,
   *   model: ?value-of<\ElevenLabs\Types\Llm>,
   *   quantity: float,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->chargeType = $values['chargeType'];
    $this->model = $values['model'];
    $this->quantity = $values['quantity'];

    $this->_dirtyFields = [
      'charge_type' => true,
      'model' => true,
      'quantity' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'charge_type',
      'contents' => $this->chargeType
    ];

    $parts[] = [
      'name' => 'model',
      'contents' => $this->model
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
