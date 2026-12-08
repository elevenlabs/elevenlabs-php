<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ResellerWelcomeEmailResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('copy', required: true)]
  public \ElevenLabs\Types\ResellerWelcomeCopy $copy;

  #[JsonProperty('is_default', required: true)]
  public bool $isDefault;

  /**
   * @var value-of<\ElevenLabs\Types\ResellerWelcomeEmailResponseLanguage>
   */
  #[JsonProperty('language', required: true)]
  public string $language;

  /**
   * @var string[]
   */
  #[JsonProperty('allowed_placeholders', required: true), ArrayType(['string'])]
  public array $allowedPlaceholders;

  /**
   * What the dashboard preview needs besides the copy, worked out as the send would.
   */
  #[JsonProperty('preview', required: true)]
  public \ElevenLabs\Types\WelcomeEmailPreview $preview;

  /**
   * @param array{
   *   copy: \ElevenLabs\Types\ResellerWelcomeCopy,
   *   isDefault: bool,
   *   language: value-of<\ElevenLabs\Types\ResellerWelcomeEmailResponseLanguage>,
   *   allowedPlaceholders: string[],
   *   preview: \ElevenLabs\Types\WelcomeEmailPreview,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->copy = $values['copy'];
    $this->isDefault = $values['isDefault'];
    $this->language = $values['language'];
    $this->allowedPlaceholders = $values['allowedPlaceholders'];
    $this->preview = $values['preview'];

    $this->_dirtyFields = [
      'copy' => true,
      'is_default' => true,
      'language' => true,
      'allowed_placeholders' => true,
      'preview' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'copy',
      'contents' => json_encode($this->copy),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'is_default',
      'contents' => $this->isDefault ? 'true' : 'false'
    ];

    $parts[] = [
      'name' => 'language',
      'contents' => $this->language
    ];

    foreach ($this->allowedPlaceholders as $item) {
      $parts[] = [
        'name' => 'allowed_placeholders',
        'contents' => $item
      ];
    }

    $parts[] = [
      'name' => 'preview',
      'contents' => json_encode($this->preview),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->copy->validate();
    $this->preview->validate();
  }
}
