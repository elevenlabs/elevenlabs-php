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
class SendAudioChunk extends JsonSerializableType
{
  /**
   * @var \ElevenLabs\Types\InputAudioChunk|\ElevenLabs\Types\UpdateKeyterms The value, exactly one of the variant types
   */
  public readonly mixed $value;

  /**
   * @var int The type index identifying which variant type is stored
   */
  private int $typeIndex;

  /**
   * Private constructor - use factory methods to create instances
   * @param \ElevenLabs\Types\InputAudioChunk|\ElevenLabs\Types\UpdateKeyterms $value
   */
  private function __construct($value, int $typeIndex)
  {
    $this->value = $value;
    $this->typeIndex = $typeIndex;
  }

  // Factory methods
  /**
   * Create a SendAudioChunk instance containing a \ElevenLabs\Types\InputAudioChunk
   */
  public static function inputAudioChunk(\ElevenLabs\Types\InputAudioChunk $inputAudioChunk): self
  {
    return new self($inputAudioChunk, 0);
  }

  /**
   * Create a SendAudioChunk instance containing a \ElevenLabs\Types\UpdateKeyterms
   */
  public static function updateKeyterms(\ElevenLabs\Types\UpdateKeyterms $updateKeyterms): self
  {
    return new self($updateKeyterms, 1);
  }

  // Type checking methods
  /**
   * Check if this SendAudioChunk contains a \ElevenLabs\Types\InputAudioChunk
   */
  public function isInputAudioChunk(): bool
  {
    return $this->typeIndex === 0;
  }

  /**
   * Check if this SendAudioChunk contains a \ElevenLabs\Types\UpdateKeyterms
   */
  public function isUpdateKeyterms(): bool
  {
    return $this->typeIndex === 1;
  }

  // Throwing getters (fail-fast)
  /**
   * Get the \ElevenLabs\Types\InputAudioChunk value
   * @throws \RuntimeException if this SendAudioChunk does not contain a \ElevenLabs\Types\InputAudioChunk
   */
  public function asInputAudioChunk(): \ElevenLabs\Types\InputAudioChunk
  {
    if (!$this->isInputAudioChunk()) {
      throw new \RuntimeException(
        'SendAudioChunk does not contain \ElevenLabs\Types\InputAudioChunk'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\UpdateKeyterms value
   * @throws \RuntimeException if this SendAudioChunk does not contain a \ElevenLabs\Types\UpdateKeyterms
   */
  public function asUpdateKeyterms(): \ElevenLabs\Types\UpdateKeyterms
  {
    if (!$this->isUpdateKeyterms()) {
      throw new \RuntimeException(
        'SendAudioChunk does not contain \ElevenLabs\Types\UpdateKeyterms'
      );
    }
    return $this->value;
  }

  // Safe getters (return null)
  /**
   * Try to get the \ElevenLabs\Types\InputAudioChunk value
   * @return \ElevenLabs\Types\InputAudioChunk|null Returns the value if this SendAudioChunk contains a \ElevenLabs\Types\InputAudioChunk, null otherwise
   */
  public function tryAsInputAudioChunk(): ?\ElevenLabs\Types\InputAudioChunk
  {
    return $this->isInputAudioChunk() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\UpdateKeyterms value
   * @return \ElevenLabs\Types\UpdateKeyterms|null Returns the value if this SendAudioChunk contains a \ElevenLabs\Types\UpdateKeyterms, null otherwise
   */
  public function tryAsUpdateKeyterms(): ?\ElevenLabs\Types\UpdateKeyterms
  {
    return $this->isUpdateKeyterms() ? $this->value : null;
  }

  /**
   * Pattern matching for exhaustive type handling
   * @template T
   * @param callable(\ElevenLabs\Types\InputAudioChunk): T $onInputAudioChunk
   * @param callable(\ElevenLabs\Types\UpdateKeyterms): T $onUpdateKeyterms
   * @return T
   */
  public function match(callable $onInputAudioChunk, callable $onUpdateKeyterms): mixed
  {
    return match ($this->typeIndex) {
      0 => $onInputAudioChunk($this->value),
      1 => $onUpdateKeyterms($this->value),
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
    /** @var list<array{instance: mixed, idx: int, score: int}> */
    $candidates = [];
    try {
      $candidate = \ElevenLabs\Types\InputAudioChunk::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 0, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\InputAudioChunk didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\UpdateKeyterms::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 1, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\UpdateKeyterms didn't match, continue to next type
    }

    if (count($candidates) === 0) {
      throw new \InvalidArgumentException('Data does not match any SendAudioChunk type');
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
    return $this->value->jsonSerialize();
  }
}
