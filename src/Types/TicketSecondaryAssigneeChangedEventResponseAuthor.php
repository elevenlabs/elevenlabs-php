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
class TicketSecondaryAssigneeChangedEventResponseAuthor extends JsonSerializableType
{
  /**
   * @var string The discriminator value identifying which variant is stored
   */
  public readonly string $type;

  /**
   * @var \ElevenLabs\Types\TicketEventRequesterAuthorResponse|\ElevenLabs\Types\TicketEventThirdPartyAuthorResponse|\ElevenLabs\Types\TicketEventAiAgentAuthorResponse|\ElevenLabs\Types\TicketEventHumanAgentAuthorResponse|array<string, mixed> The value, exactly one of the variant types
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
   * @throws \RuntimeException if this TicketSecondaryAssigneeChangedEventResponseAuthor holds a known variant
   */
  public function _asUnknown(): array
  {
    if (!$this->_isUnknown()) {
      throw new \RuntimeException(
        'TicketSecondaryAssigneeChangedEventResponseAuthor does not contain an unknown variant'
      );
    }
    /** @var array<string, mixed> $value */
    $value = $this->value;
    return $value;
  }

  /**
   * Private constructor - use factory methods to create instances
   * @param \ElevenLabs\Types\TicketEventRequesterAuthorResponse|\ElevenLabs\Types\TicketEventThirdPartyAuthorResponse|\ElevenLabs\Types\TicketEventAiAgentAuthorResponse|\ElevenLabs\Types\TicketEventHumanAgentAuthorResponse|array<string, mixed> $value
   */
  private function __construct($value, int $typeIndex)
  {
    $this->value = $value;
    $this->typeIndex = $typeIndex;
    $this->type = match ($typeIndex) {
      0 => 'requester',
      1 => 'third_party',
      2 => 'ai_agent',
      3 => 'human_agent',
      self::UNKNOWN => '_unknown',
      default => throw new \UnexpectedValueException("Unknown type index: $typeIndex")
    };
  }

  // Factory methods
  /**
   * Create a TicketSecondaryAssigneeChangedEventResponseAuthor instance containing a \ElevenLabs\Types\TicketEventRequesterAuthorResponse
   */
  public static function requester(
    \ElevenLabs\Types\TicketEventRequesterAuthorResponse $requester
  ): self {
    return new self($requester, 0);
  }

  /**
   * Create a TicketSecondaryAssigneeChangedEventResponseAuthor instance containing a \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse
   */
  public static function thirdParty(
    \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse $thirdParty
  ): self {
    return new self($thirdParty, 1);
  }

  /**
   * Create a TicketSecondaryAssigneeChangedEventResponseAuthor instance containing a \ElevenLabs\Types\TicketEventAiAgentAuthorResponse
   */
  public static function aiAgent(\ElevenLabs\Types\TicketEventAiAgentAuthorResponse $aiAgent): self
  {
    return new self($aiAgent, 2);
  }

  /**
   * Create a TicketSecondaryAssigneeChangedEventResponseAuthor instance containing a \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse
   */
  public static function humanAgent(
    \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse $humanAgent
  ): self {
    return new self($humanAgent, 3);
  }

  // Type checking methods
  /**
   * Check if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventRequesterAuthorResponse
   */
  public function isRequester(): bool
  {
    return $this->typeIndex === 0;
  }

  /**
   * Check if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse
   */
  public function isThirdParty(): bool
  {
    return $this->typeIndex === 1;
  }

  /**
   * Check if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventAiAgentAuthorResponse
   */
  public function isAiAgent(): bool
  {
    return $this->typeIndex === 2;
  }

  /**
   * Check if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse
   */
  public function isHumanAgent(): bool
  {
    return $this->typeIndex === 3;
  }

  // Throwing getters (fail-fast)
  /**
   * Get the \ElevenLabs\Types\TicketEventRequesterAuthorResponse value
   * @throws \RuntimeException if this TicketSecondaryAssigneeChangedEventResponseAuthor does not contain a \ElevenLabs\Types\TicketEventRequesterAuthorResponse
   */
  public function asRequester(): \ElevenLabs\Types\TicketEventRequesterAuthorResponse
  {
    if (!$this->isRequester()) {
      throw new \RuntimeException(
        'TicketSecondaryAssigneeChangedEventResponseAuthor does not contain \ElevenLabs\Types\TicketEventRequesterAuthorResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse value
   * @throws \RuntimeException if this TicketSecondaryAssigneeChangedEventResponseAuthor does not contain a \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse
   */
  public function asThirdParty(): \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse
  {
    if (!$this->isThirdParty()) {
      throw new \RuntimeException(
        'TicketSecondaryAssigneeChangedEventResponseAuthor does not contain \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketEventAiAgentAuthorResponse value
   * @throws \RuntimeException if this TicketSecondaryAssigneeChangedEventResponseAuthor does not contain a \ElevenLabs\Types\TicketEventAiAgentAuthorResponse
   */
  public function asAiAgent(): \ElevenLabs\Types\TicketEventAiAgentAuthorResponse
  {
    if (!$this->isAiAgent()) {
      throw new \RuntimeException(
        'TicketSecondaryAssigneeChangedEventResponseAuthor does not contain \ElevenLabs\Types\TicketEventAiAgentAuthorResponse'
      );
    }
    return $this->value;
  }

  /**
   * Get the \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse value
   * @throws \RuntimeException if this TicketSecondaryAssigneeChangedEventResponseAuthor does not contain a \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse
   */
  public function asHumanAgent(): \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse
  {
    if (!$this->isHumanAgent()) {
      throw new \RuntimeException(
        'TicketSecondaryAssigneeChangedEventResponseAuthor does not contain \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse'
      );
    }
    return $this->value;
  }

  // Safe getters (return null)
  /**
   * Try to get the \ElevenLabs\Types\TicketEventRequesterAuthorResponse value
   * @return \ElevenLabs\Types\TicketEventRequesterAuthorResponse|null Returns the value if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventRequesterAuthorResponse, null otherwise
   */
  public function tryAsRequester(): ?\ElevenLabs\Types\TicketEventRequesterAuthorResponse
  {
    return $this->isRequester() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse value
   * @return \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse|null Returns the value if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse, null otherwise
   */
  public function tryAsThirdParty(): ?\ElevenLabs\Types\TicketEventThirdPartyAuthorResponse
  {
    return $this->isThirdParty() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketEventAiAgentAuthorResponse value
   * @return \ElevenLabs\Types\TicketEventAiAgentAuthorResponse|null Returns the value if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventAiAgentAuthorResponse, null otherwise
   */
  public function tryAsAiAgent(): ?\ElevenLabs\Types\TicketEventAiAgentAuthorResponse
  {
    return $this->isAiAgent() ? $this->value : null;
  }

  /**
   * Try to get the \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse value
   * @return \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse|null Returns the value if this TicketSecondaryAssigneeChangedEventResponseAuthor contains a \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse, null otherwise
   */
  public function tryAsHumanAgent(): ?\ElevenLabs\Types\TicketEventHumanAgentAuthorResponse
  {
    return $this->isHumanAgent() ? $this->value : null;
  }

  /**
   * Pattern matching for exhaustive type handling
   * @template T
   * @param callable(\ElevenLabs\Types\TicketEventRequesterAuthorResponse): T $onRequester
   * @param callable(\ElevenLabs\Types\TicketEventThirdPartyAuthorResponse): T $onThirdParty
   * @param callable(\ElevenLabs\Types\TicketEventAiAgentAuthorResponse): T $onAiAgent
   * @param callable(\ElevenLabs\Types\TicketEventHumanAgentAuthorResponse): T $onHumanAgent
   * @return T
   */
  public function match(
    callable $onRequester,
    callable $onThirdParty,
    callable $onAiAgent,
    callable $onHumanAgent
  ): mixed {
    return match ($this->typeIndex) {
      0 => $onRequester($this->value),
      1 => $onThirdParty($this->value),
      2 => $onAiAgent($this->value),
      3 => $onHumanAgent($this->value),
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
    if (is_array($data) && isset($data['type']) && is_string($data['type'])) {
      switch ($data['type']) {
        case 'ai_agent':
          return new self(\ElevenLabs\Types\TicketEventAiAgentAuthorResponse::fromArray($data), 2);
        case 'human_agent':
          return new self(
            \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse::fromArray($data),
            3
          );
        case 'requester':
          return new self(
            \ElevenLabs\Types\TicketEventRequesterAuthorResponse::fromArray($data),
            0
          );
        case 'third_party':
          return new self(
            \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse::fromArray($data),
            1
          );
        default:
          // A variant the API added after this SDK was generated: kept, not rejected.
          return new self($data, self::UNKNOWN);
      }
    }

    /** @var list<array{instance: mixed, idx: int, score: int}> */
    $candidates = [];
    try {
      $candidate = \ElevenLabs\Types\TicketEventRequesterAuthorResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 0, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketEventRequesterAuthorResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 1, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketEventThirdPartyAuthorResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketEventAiAgentAuthorResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 2, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketEventAiAgentAuthorResponse didn't match, continue to next type
    }

    try {
      $candidate = \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse::fromArray($data);
      // Keys the variant actually mapped = input keys minus the ones it could not place.
      $score = count($data) - count($candidate->getAdditionalProperties());
      $candidates[] = ['instance' => $candidate, 'idx' => 3, 'score' => $score];
    } catch (\Throwable $e) {
      // Throwable, because under fernMode "this variant does not match" arrives as whatever
      // the shared deserializer raises — a JsonException for a missing required field, not
      // just a TypeError. Narrowing it turns a non-matching variant into a fatal.
      // \ElevenLabs\Types\TicketEventHumanAgentAuthorResponse didn't match, continue to next type
    }

    if (count($candidates) === 0) {
      throw new \InvalidArgumentException(
        'Data does not match any TicketSecondaryAssigneeChangedEventResponseAuthor type'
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
