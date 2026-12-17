<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class LargeResultHandling extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('enabled', required: true)]
  public bool $enabled;

  /**
   * Results longer than this many characters reach the agent in text conversations as a preview it can read from; if not set, the default for the model is used.
   */
  #[JsonProperty('max_text_result_length')]
  public ?int $maxTextResultLength;

  /**
   * Results longer than this many characters reach the agent in voice conversations as a preview it can read from; if not set, the default for the model is used.
   */
  #[JsonProperty('max_voice_result_length')]
  public ?int $maxVoiceResultLength;

  /**
   * @param array{
   *   enabled: bool,
   *   maxTextResultLength?: ?int,
   *   maxVoiceResultLength?: ?int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->enabled = $values['enabled'];
    $this->maxTextResultLength = $values['maxTextResultLength'] ?? null;
    $this->maxVoiceResultLength = $values['maxVoiceResultLength'] ?? null;

    $this->_dirtyFields = [
      'enabled' => true
    ];
    if (array_key_exists('maxTextResultLength', $values)) {
      $this->_dirtyFields['max_text_result_length'] = true;
    }
    if (array_key_exists('maxVoiceResultLength', $values)) {
      $this->_dirtyFields['max_voice_result_length'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'enabled',
      'contents' => $this->enabled ? 'true' : 'false'
    ];

    if ($this->maxTextResultLength !== null) {
      $parts[] = [
        'name' => 'max_text_result_length',
        'contents' => (string) $this->maxTextResultLength
      ];
    }

    if ($this->maxVoiceResultLength !== null) {
      $parts[] = [
        'name' => 'max_voice_result_length',
        'contents' => (string) $this->maxVoiceResultLength
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateNumber($this->maxTextResultLength, 'max_text_result_length', max: 262144);
    Validator::validateNumber($this->maxVoiceResultLength, 'max_voice_result_length', max: 262144);
  }
}
