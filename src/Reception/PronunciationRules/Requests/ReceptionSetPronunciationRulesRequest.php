<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\PronunciationRules\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * Request model for replacing the workspace's pronunciation rules.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ReceptionSetPronunciationRulesRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * The customer workspace a reseller's API key acts on.
   */
  public string $xiWorkspaceId;

  /**
   * @var \ElevenLabs\Types\ReceptionPronunciationRule[]
   * The full list of pronunciation rules; sending it replaces the stored list.
   */
  #[
    JsonProperty('rules', required: true),
    ArrayType([\ElevenLabs\Types\ReceptionPronunciationRule::class])
  ]
  public array $rules;

  /**
   * @param array{
   *   xiWorkspaceId: string,
   *   rules: \ElevenLabs\Types\ReceptionPronunciationRule[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->xiWorkspaceId = $values['xiWorkspaceId'];
    $this->rules = $values['rules'];

    $this->_dirtyFields = [
      'rules' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'rules',
      'contents' => json_encode($this->rules),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->rules as $item) {
      $item->validate();
    }
    Validator::validateArray($this->rules, 'rules', maxItems: 100);
  }
}
