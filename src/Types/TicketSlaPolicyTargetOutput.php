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
class TicketSlaPolicyTargetOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\SlaMetric>
   */
  #[JsonProperty('metric', required: true)]
  public string $metric;

  /**
   * @var ?value-of<\ElevenLabs\Types\TicketPriority>
   */
  #[JsonProperty('priority', required: true)]
  public ?string $priority;

  #[JsonProperty('duration_secs', required: true)]
  public int $durationSecs;

  /**
   * @param array{
   *   metric: value-of<\ElevenLabs\Types\SlaMetric>,
   *   priority: ?value-of<\ElevenLabs\Types\TicketPriority>,
   *   durationSecs: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->metric = $values['metric'];
    $this->priority = $values['priority'];
    $this->durationSecs = $values['durationSecs'];

    $this->_dirtyFields = [
      'metric' => true,
      'priority' => true,
      'duration_secs' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'metric',
      'contents' => $this->metric
    ];

    $parts[] = [
      'name' => 'priority',
      'contents' => $this->priority
    ];

    $parts[] = [
      'name' => 'duration_secs',
      'contents' => (string) $this->durationSecs
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
