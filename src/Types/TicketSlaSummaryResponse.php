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
class TicketSlaSummaryResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\SlaMetric>
   */
  #[JsonProperty('metric', required: true)]
  public string $metric;

  #[JsonProperty('duration_secs', required: true)]
  public int $durationSecs;

  #[JsonProperty('started_at_unix_secs', required: true)]
  public int $startedAtUnixSecs;

  #[JsonProperty('due_at_unix_secs', required: true)]
  public int $dueAtUnixSecs;

  /**
   * @param array{
   *   metric: value-of<\ElevenLabs\Types\SlaMetric>,
   *   durationSecs: int,
   *   startedAtUnixSecs: int,
   *   dueAtUnixSecs: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->metric = $values['metric'];
    $this->durationSecs = $values['durationSecs'];
    $this->startedAtUnixSecs = $values['startedAtUnixSecs'];
    $this->dueAtUnixSecs = $values['dueAtUnixSecs'];

    $this->_dirtyFields = [
      'metric' => true,
      'duration_secs' => true,
      'started_at_unix_secs' => true,
      'due_at_unix_secs' => true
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
      'name' => 'duration_secs',
      'contents' => (string) $this->durationSecs
    ];

    $parts[] = [
      'name' => 'started_at_unix_secs',
      'contents' => (string) $this->startedAtUnixSecs
    ];

    $parts[] = [
      'name' => 'due_at_unix_secs',
      'contents' => (string) $this->dueAtUnixSecs
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
