<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Utils\Validator;

/**
 * Per-reseller email settings. Not on the branding or experience requests: dedicated routes write it.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ResellerEmailBranding extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('brand_color')]
  public ?string $brandColor;

  #[JsonProperty('button_text_color')]
  public ?string $buttonTextColor;

  /**
   * @var ?value-of<\ElevenLabs\Types\ResellerEmailBrandingLanguage>
   */
  #[JsonProperty('language')]
  public ?string $language;

  /**
   * @param array{
   *   brandColor?: ?string,
   *   buttonTextColor?: ?string,
   *   language?: ?value-of<\ElevenLabs\Types\ResellerEmailBrandingLanguage>,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->brandColor = $values['brandColor'] ?? null;
    $this->buttonTextColor = $values['buttonTextColor'] ?? null;
    $this->language = $values['language'] ?? null;

    if (array_key_exists('brandColor', $values)) {
      $this->_dirtyFields['brand_color'] = true;
    }
    if (array_key_exists('buttonTextColor', $values)) {
      $this->_dirtyFields['button_text_color'] = true;
    }
    if (array_key_exists('language', $values)) {
      $this->_dirtyFields['language'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->brandColor !== null) {
      $parts[] = [
        'name' => 'brand_color',
        'contents' => $this->brandColor
      ];
    }

    if ($this->buttonTextColor !== null) {
      $parts[] = [
        'name' => 'button_text_color',
        'contents' => $this->buttonTextColor
      ];
    }

    if ($this->language !== null) {
      $parts[] = [
        'name' => 'language',
        'contents' => $this->language
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->brandColor, 'brand_color', pattern: '^#[0-9A-Fa-f]{6}$');
    Validator::validateString(
      $this->buttonTextColor,
      'button_text_color',
      pattern: '^#[0-9A-Fa-f]{6}$'
    );
  }
}
