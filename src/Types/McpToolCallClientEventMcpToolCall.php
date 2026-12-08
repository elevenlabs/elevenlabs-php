<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;

/**
 * Discriminated union type (oneOf) representing exactly one of multiple possible types.
 *
 * This class implements a type-safe union where the value can be exactly one of the
 * defined variant types. It provides factory methods for construction, type-checking
 * methods, safe and throwing getters, and pattern matching for exhaustive handling.
 *
 * The oneOf pattern enforces that only one type can be present at a time, unlike anyOf
 * which allows multiple types simultaneously.
 */
class McpToolCallClientEventMcpToolCall extends JsonSerializableType
{
  /**
   * @var string The discriminator value identifying which variant is stored
   */
  public readonly string $state;

  /**
   * @var \ElevenLabs\Types\McpToolCallClientEventLoadingData|\ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData|\ElevenLabs\Types\McpToolCallClientEventSuccessData|\ElevenLabs\Types\McpToolCallClientEventFailureData|array<string, mixed> The value, exactly one of the variant types
   */
  public readonly mixed $value;

  /**
   * @var int The type index identifying which variant type is stored
   */
  private int $typeIndex;

  /** The type index of a payload whose discriminator names no variant this SDK knows. */
  private const UNKNOWN = -1;

  /**
   * Whether the payload's discriminator named a variant this SDK does not know (a variant added to
   * the API after this SDK was generated). Its raw payload is kept, as Fern's `_unknown` variant does.
   *
   * Underscore-prefixed because a union may legitimately have a variant NAMED `unknown`, whose own
   * accessors are `isUnknown()`/`asUnknown()`. Declaring both is a fatal `Cannot redeclare` and the
   * class cannot load at all. The prefix matches Fern's `_unknown` sentinel and Java's
   * `_isUnknown()`/`_getUnknown()`, and a variant accessor is always `isX`/`asX`, never `_isX` --
   * so the two can never collide whatever a spec calls its variants.
   */
  public function _isUnknown(): bool
  {
    return $this->typeIndex === self::UNKNOWN;
  }

  /**
   * @return array<string, mixed> The raw payload of an unknown variant
   * @throws \RuntimeException if this McpToolCallClientEventMcpToolCall holds a known variant
   */
  public function _asUnknown(): array
  {
    if (!$this->_isUnknown()) {
      throw new \RuntimeException(
        'McpToolCallClientEventMcpToolCall does not contain an unknown variant'
      );
    }
    /** @var array<string, mixed> $value */
    $value = $this->value;
    return $value;
  }

  /**
   * Private constructor - use factory methods to create instances
   * @param \ElevenLabs\Types\McpToolCallClientEventLoadingData|\ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData|\ElevenLabs\Types\McpToolCallClientEventSuccessData|\ElevenLabs\Types\McpToolCallClientEventFailureData|array<string, mixed> $value
   */
  private function __construct($value, int $typeIndex)
  {
    $this->value = $value;
    $this->typeIndex = $typeIndex;
    $this->state = match ($typeIndex) {
      0 => 'loading',
      1 => 'awaiting_approval',
      2 => 'success',
      3 => 'failure',
      self::UNKNOWN => '_unknown',
      default => throw new \UnexpectedValueException("Unknown type index: $typeIndex")
    };
  }

  // Factory methods
  /**
   * Create a McpToolCallClientEventMcpToolCall instance containing a \ElevenLabs\Types\McpToolCallClientEventLoadingData
   */
  public static function loading(\ElevenLabs\Types\McpToolCallClientEventLoadingData $loading): self
  {
    return new self($loading, 0);
  }

  /**
   * Create a McpToolCallClientEventMcpToolCall instance containing a \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData
   */
  public static function awaitingApproval(
    \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData $awaitingApproval
  ): self {
    return new self($awaitingApproval, 1);
  }

  /**
   * Create a McpToolCallClientEventMcpToolCall instance containing a \ElevenLabs\Types\McpToolCallClientEventSuccessData
   */
  public static function success(\ElevenLabs\Types\McpToolCallClientEventSuccessData $success): self
  {
    return new self($success, 2);
  }

  /**
   * Create a McpToolCallClientEventMcpToolCall instance containing a \ElevenLabs\Types\McpToolCallClientEventFailureData
   */
  public static function failure(\ElevenLabs\Types\McpToolCallClientEventFailureData $failure): self
  {
    return new self($failure, 3);
  }

  // Type checking methods
  /**
   * Check if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventLoadingData
   */
  public function isLoading(): bool
  {
    return $this->typeIndex === 0;
  }

  /**
   * Check if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData
   */
  public function isAwaitingApproval(): bool
  {
    return $this->typeIndex === 1;
  }

  /**
   * Check if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventSuccessData
   */
  public function isSuccess(): bool
  {
    return $this->typeIndex === 2;
  }

  /**
   * Check if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventFailureData
   */
  public function isFailure(): bool
  {
    return $this->typeIndex === 3;
  }

  // Throwing getters (fail-fast)
  /**
   * Get the \ElevenLabs\Types\McpToolCallClientEventLoadingData value
   * @throws \RuntimeException if this McpToolCallClientEventMcpToolCall does not contain a \ElevenLabs\Types\McpToolCallClientEventLoadingData
   */
  public function asLoading(): \ElevenLabs\Types\McpToolCallClientEventLoadingData
  {
    if (!$this->isLoading()) {
      throw new \RuntimeException(
        'McpToolCallClientEventMcpToolCall does not contain \ElevenLabs\Types\McpToolCallClientEventLoadingData'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData value
   * @throws \RuntimeException if this McpToolCallClientEventMcpToolCall does not contain a \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData
   */
  public function asAwaitingApproval(): \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData
  {
    if (!$this->isAwaitingApproval()) {
      throw new \RuntimeException(
        'McpToolCallClientEventMcpToolCall does not contain \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\McpToolCallClientEventSuccessData value
   * @throws \RuntimeException if this McpToolCallClientEventMcpToolCall does not contain a \ElevenLabs\Types\McpToolCallClientEventSuccessData
   */
  public function asSuccess(): \ElevenLabs\Types\McpToolCallClientEventSuccessData
  {
    if (!$this->isSuccess()) {
      throw new \RuntimeException(
        'McpToolCallClientEventMcpToolCall does not contain \ElevenLabs\Types\McpToolCallClientEventSuccessData'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\McpToolCallClientEventFailureData value
   * @throws \RuntimeException if this McpToolCallClientEventMcpToolCall does not contain a \ElevenLabs\Types\McpToolCallClientEventFailureData
   */
  public function asFailure(): \ElevenLabs\Types\McpToolCallClientEventFailureData
  {
    if (!$this->isFailure()) {
      throw new \RuntimeException(
        'McpToolCallClientEventMcpToolCall does not contain \ElevenLabs\Types\McpToolCallClientEventFailureData'
      );
    }
    return $this->value;
  }

  // Safe getters (return null)
  /**
   * Try to get the \ElevenLabs\Types\McpToolCallClientEventLoadingData value
   * @return \ElevenLabs\Types\McpToolCallClientEventLoadingData|null Returns the value if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventLoadingData, null otherwise
   */
  public function tryAsLoading(): ?\ElevenLabs\Types\McpToolCallClientEventLoadingData
  {
    return $this->isLoading() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData value
   * @return \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData|null Returns the value if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData, null otherwise
   */
  public function tryAsAwaitingApproval(): ?\ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData
  {
    return $this->isAwaitingApproval() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\McpToolCallClientEventSuccessData value
   * @return \ElevenLabs\Types\McpToolCallClientEventSuccessData|null Returns the value if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventSuccessData, null otherwise
   */
  public function tryAsSuccess(): ?\ElevenLabs\Types\McpToolCallClientEventSuccessData
  {
    return $this->isSuccess() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\McpToolCallClientEventFailureData value
   * @return \ElevenLabs\Types\McpToolCallClientEventFailureData|null Returns the value if this McpToolCallClientEventMcpToolCall contains a \ElevenLabs\Types\McpToolCallClientEventFailureData, null otherwise
   */
  public function tryAsFailure(): ?\ElevenLabs\Types\McpToolCallClientEventFailureData
  {
    return $this->isFailure() ? $this->value : null;
  }

  /**
   * Pattern matching for exhaustive type handling
   * @template T
   * @param callable(\ElevenLabs\Types\McpToolCallClientEventLoadingData): T $onLoading
   * @param callable(\ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData): T $onAwaitingApproval
   * @param callable(\ElevenLabs\Types\McpToolCallClientEventSuccessData): T $onSuccess
   * @param callable(\ElevenLabs\Types\McpToolCallClientEventFailureData): T $onFailure
   * @return T
   */
  public function match(
    callable $onLoading,
    callable $onAwaitingApproval,
    callable $onSuccess,
    callable $onFailure
  ): mixed {
    return match ($this->typeIndex) {
      0 => $onLoading($this->value),
      1 => $onAwaitingApproval($this->value),
      2 => $onSuccess($this->value),
      3 => $onFailure($this->value),
      default => throw new \UnexpectedValueException("Unknown type index: $this->typeIndex")
    };
  }

  /**
   * Deserialize from data - try each type in order
   * @param array<string, mixed> $data
   * @return self
   * @throws \InvalidArgumentException if data doesn't match any type
   */
  public static function fromArray(array $data): self
  {
    // Best-match-wins: collect every variant that fromArray() accepted,
    // score each by how many of the input keys it actually consumed
    // (looked up via the per-instance _dirtyFields populated by the
    // variant's own fromArray), then keep the highest-scoring one. Ties
    // break to the first-declared variant because PHP's usort is stable
    // when compared values are equal and we visit variants in order.
    // This is what makes oneOf with overlapping schemas (e.g. Cat & Dog
    // both have `name`, only Cat has `color`) pick the right variant
    // when discriminating fields are present.
    // The payload's own discriminator value picks the variant. Scoring alone ties whenever two
    // members have the same shape and differ only in that constant, and the first would win.
    if (is_array($data) && isset($data['state']) && is_string($data['state'])) {
      switch ($data['state']) {
        case 'loading':
          return new self(\ElevenLabs\Types\McpToolCallClientEventLoadingData::fromArray($data), 0);
        case 'awaiting_approval':
          return new self(
            \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData::fromArray($data),
            1
          );
        case 'success':
          return new self(\ElevenLabs\Types\McpToolCallClientEventSuccessData::fromArray($data), 2);
        case 'failure':
          return new self(\ElevenLabs\Types\McpToolCallClientEventFailureData::fromArray($data), 3);
        default:
          // A variant the API added after this SDK was generated: kept, not rejected.
          return new self($data, self::UNKNOWN);
      }
    }

    /** @var list<array{instance: mixed, idx: int, score: int}> */
    $candidates = [];
    try {
      $candidate = \ElevenLabs\Types\McpToolCallClientEventLoadingData::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 0, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\McpToolCallClientEventLoadingData didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 1, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\McpToolCallClientEventAwaitingApprovalData didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\McpToolCallClientEventSuccessData::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 2, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\McpToolCallClientEventSuccessData didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\McpToolCallClientEventFailureData::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 3, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\McpToolCallClientEventFailureData didn't match, continue to next type
    }

    if (count($candidates) === 0) {
      throw new \InvalidArgumentException(
        'Data does not match any McpToolCallClientEventMcpToolCall type'
      );
    }
    $best = $candidates[0];
    foreach ($candidates as $candidate) {
      if ($candidate['score'] > $best['score']) {
        $best = $candidate;
      }
    }
    return new self($best['instance'], $best['idx']);
  }

  /**
   * Serialize to JSON - returns the serialized inner value
   *
   * @return array<mixed>
   */
  public function jsonSerialize(): array
  {
    if ($this->_isUnknown()) {
      return $this->_asUnknown();
    }
    return $this->value->jsonSerialize();
  }
}
