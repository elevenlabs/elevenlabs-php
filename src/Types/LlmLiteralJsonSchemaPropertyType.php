<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;

/**
 * Union type (anyOf) representing one or more of multiple possible types simultaneously.
 *
 * This class implements a type-safe union where the value can match multiple variant
 * types at the same time. It provides factory methods for construction, presence-checking
 * methods, and getters for accessing each matched type.
 *
 * The anyOf pattern differs from oneOf by allowing multiple types to be present
 * simultaneously. During deserialization, all types that successfully match the
 * input data are stored.
 */
class LlmLiteralJsonSchemaPropertyType extends JsonSerializableType
{
  /**
   * @var array<string, mixed> Internal storage for all matched types (keyed by variant)
   */
  private array $values = [];

  /**
   * Private constructor - use factory methods to create instances
   * @param array<string, mixed> $values
   */
  private function __construct(array $values)
  {
    $this->values = $values;
  }

  /**
   * Create a LlmLiteralJsonSchemaPropertyType from multiple types
   * @param array<mixed> $values Array of type instances
   * @return self
   */
  public static function fromMultiple(array $values): self
  {
    $mappedValues = [];
    foreach ($values as $value) {
      if ($value instanceof \ElevenLabs\Types\Type13) {
        $mappedValues['type13'] = $value;
      }
      if (is_array($value) && array_is_list($value)) {
        $mappedValues['array'] = $value;
      }
    }
    return new self($mappedValues);
  }

  // Check presence methods
  /**
   * Check if this LlmLiteralJsonSchemaPropertyType contains a \ElevenLabs\Types\Type13
   */
  public function hasType13(): bool
  {
    return isset($this->values['type13']);
  }

  /**
   * Check if this LlmLiteralJsonSchemaPropertyType contains a array
   */
  public function hasArray(): bool
  {
    return isset($this->values['array']);
  }

  // Getter methods
  /**
   * Get the \ElevenLabs\Types\Type13 value if present
   * @return \ElevenLabs\Types\Type13|null
   */
  public function getType13(): ?\ElevenLabs\Types\Type13
  {
    return $this->values['type13'] ?? null;
  }

  /**
   * Get the array value if present
   * @return array|null
   */
  public function getArray(): ?array
  {
    return $this->values['array'] ?? null;
  }

  /**
   * Get all matched types
   * @return array<mixed>
   */
  public function getAllMatches(): array
  {
    return array_values($this->values);
  }

  /**
   * Deserialize from array - try all types, keep successful ones
   * @param mixed $data
   * @return self
   * @throws \InvalidArgumentException if data doesn't match any type
   */
  public static function fromArray(mixed $data): self
  {
    $matches = [];

    // Try each type and collect successful matches
    if (
      (is_string($data) || is_int($data)) &&
      ($enumValue = \ElevenLabs\Types\Type13::tryFrom($data)) !== null
    ) {
      $matches['type13'] = $enumValue;
    }

    if (is_array($data) && array_is_list($data)) {
      $matches['array'] = $data;
    }

    if (empty($matches)) {
      throw new \InvalidArgumentException(
        'Data does not match any LlmLiteralJsonSchemaPropertyType type'
      );
    }

    return new self($matches);
  }

  protected function encodesEmptyArrayAsList(): bool
  {
    return array_key_exists('array', $this->values);
  }

  /**
   * Serialize to JSON - merge all values
   */
  public function jsonSerialize(): mixed
  {
    $result = [];
    foreach ($this->values as $value) {
      // A scalar or enum match is the whole value; there is nothing to merge it with.
      if ($value instanceof \BackedEnum) {
        return $value->value;
      }
      if (!is_object($value) && !is_array($value)) {
        return $value;
      }
      if ($value instanceof \JsonSerializable) {
        $serialized = $value->jsonSerialize();
      } elseif (is_array($value)) {
        $serialized = $value;
      } else {
        $serialized = get_object_vars($value);
      }

      if (is_array($serialized)) {
        $result = array_merge($result, $serialized);
      }
    }
    return $result;
  }
}
