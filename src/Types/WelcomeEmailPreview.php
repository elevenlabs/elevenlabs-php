<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * What the dashboard preview needs besides the copy, worked out as the send would.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class WelcomeEmailPreview extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var array<string, string>
   */
  #[JsonProperty('brand_values', required: true), ArrayType(['string' => 'string'])]
  public array $brandValues;

  #[JsonProperty('from_line', required: true)]
  public string $fromLine;

  #[JsonProperty('product_name', required: true)]
  public string $productName;

  #[JsonProperty('logo_url', required: true)]
  public ?string $logoUrl;

  #[JsonProperty('brand_color', required: true)]
  public string $brandColor;

  #[JsonProperty('button_text_color', required: true)]
  public string $buttonTextColor;

  /**
   * @param array{
   *   brandValues: array<string, string>,
   *   fromLine: string,
   *   productName: string,
   *   logoUrl: ?string,
   *   brandColor: string,
   *   buttonTextColor: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->brandValues = $values['brandValues'];
    $this->fromLine = $values['fromLine'];
    $this->productName = $values['productName'];
    $this->logoUrl = $values['logoUrl'];
    $this->brandColor = $values['brandColor'];
    $this->buttonTextColor = $values['buttonTextColor'];

    $this->_dirtyFields = [
      'brand_values' => true,
      'from_line' => true,
      'product_name' => true,
      'logo_url' => true,
      'brand_color' => true,
      'button_text_color' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'brand_values',
      'contents' => json_encode($this->brandValues),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'from_line',
      'contents' => $this->fromLine
    ];

    $parts[] = [
      'name' => 'product_name',
      'contents' => $this->productName
    ];

    $parts[] = [
      'name' => 'logo_url',
      'contents' => $this->logoUrl
    ];

    $parts[] = [
      'name' => 'brand_color',
      'contents' => $this->brandColor
    ];

    $parts[] = [
      'name' => 'button_text_color',
      'contents' => $this->buttonTextColor
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
