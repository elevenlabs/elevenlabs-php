<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * The workspace's pronunciation rules, shared by every receptionist and the assistant.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ReceptionPronunciationRulesResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\ReceptionPronunciationRule[]|null
   * The full list of pronunciation rules; sending it replaces the stored list.
   */
  #[JsonProperty('rules'), ArrayType([\ElevenLabs\Types\ReceptionPronunciationRule::class])]
  public ?array $rules;

  /**
   * @param array{
   *   rules?: \ElevenLabs\Types\ReceptionPronunciationRule[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->rules = $values['rules'] ?? null;

    if (array_key_exists('rules', $values)) {
      $this->_dirtyFields['rules'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->rules !== null) {
      $parts[] = [
        'name' => 'rules',
        'contents' => json_encode($this->rules),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->rules ?? [] as $item) {
      $item->validate();
    }
    Validator::validateArray($this->rules, 'rules', maxItems: 100);
  }
}
