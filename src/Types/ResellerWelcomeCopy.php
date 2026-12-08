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
class ResellerWelcomeCopy extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\BookingDetailRow[]|null
   */
  #[JsonProperty('details_table'), ArrayType([\ElevenLabs\Types\BookingDetailRow::class])]
  public ?array $detailsTable;

  /**
   * @var \ElevenLabs\Types\ResellerWelcomeCopySubjectItem[]|null
   */
  #[JsonProperty('subject'), ArrayType([\ElevenLabs\Types\ResellerWelcomeCopySubjectItem::class])]
  public ?array $subject;

  /**
   * @var \ElevenLabs\Types\ResellerWelcomeCopyHeadingItem[]|null
   */
  #[JsonProperty('heading'), ArrayType([\ElevenLabs\Types\ResellerWelcomeCopyHeadingItem::class])]
  public ?array $heading;

  /**
   * @var \ElevenLabs\Types\ResellerWelcomeCopyGreetingItem[]|null
   */
  #[JsonProperty('greeting'), ArrayType([\ElevenLabs\Types\ResellerWelcomeCopyGreetingItem::class])]
  public ?array $greeting;

  /**
   * @var \ElevenLabs\Types\ResellerWelcomeCopyIntroItem[]|null
   */
  #[JsonProperty('intro'), ArrayType([\ElevenLabs\Types\ResellerWelcomeCopyIntroItem::class])]
  public ?array $intro;

  /**
   * @var \ElevenLabs\Types\ResellerWelcomeCopyBodyItem[]|null
   */
  #[JsonProperty('body'), ArrayType([\ElevenLabs\Types\ResellerWelcomeCopyBodyItem::class])]
  public ?array $body;

  /**
   * @var \ElevenLabs\Types\ResellerWelcomeCopyCtaLabelItem[]|null
   */
  #[
    JsonProperty('cta_label'),
    ArrayType([\ElevenLabs\Types\ResellerWelcomeCopyCtaLabelItem::class])
  ]
  public ?array $ctaLabel;

  /**
   * @var \ElevenLabs\Types\ResellerWelcomeCopyClosingItem[]|null
   */
  #[JsonProperty('closing'), ArrayType([\ElevenLabs\Types\ResellerWelcomeCopyClosingItem::class])]
  public ?array $closing;

  /**
   * @param array{
   *   detailsTable?: \ElevenLabs\Types\BookingDetailRow[]|null,
   *   subject?: \ElevenLabs\Types\ResellerWelcomeCopySubjectItem[]|null,
   *   heading?: \ElevenLabs\Types\ResellerWelcomeCopyHeadingItem[]|null,
   *   greeting?: \ElevenLabs\Types\ResellerWelcomeCopyGreetingItem[]|null,
   *   intro?: \ElevenLabs\Types\ResellerWelcomeCopyIntroItem[]|null,
   *   body?: \ElevenLabs\Types\ResellerWelcomeCopyBodyItem[]|null,
   *   ctaLabel?: \ElevenLabs\Types\ResellerWelcomeCopyCtaLabelItem[]|null,
   *   closing?: \ElevenLabs\Types\ResellerWelcomeCopyClosingItem[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->detailsTable = $values['detailsTable'] ?? null;
    $this->subject = $values['subject'] ?? null;
    $this->heading = $values['heading'] ?? null;
    $this->greeting = $values['greeting'] ?? null;
    $this->intro = $values['intro'] ?? null;
    $this->body = $values['body'] ?? null;
    $this->ctaLabel = $values['ctaLabel'] ?? null;
    $this->closing = $values['closing'] ?? null;

    if (array_key_exists('detailsTable', $values)) {
      $this->_dirtyFields['details_table'] = true;
    }
    if (array_key_exists('subject', $values)) {
      $this->_dirtyFields['subject'] = true;
    }
    if (array_key_exists('heading', $values)) {
      $this->_dirtyFields['heading'] = true;
    }
    if (array_key_exists('greeting', $values)) {
      $this->_dirtyFields['greeting'] = true;
    }
    if (array_key_exists('intro', $values)) {
      $this->_dirtyFields['intro'] = true;
    }
    if (array_key_exists('body', $values)) {
      $this->_dirtyFields['body'] = true;
    }
    if (array_key_exists('ctaLabel', $values)) {
      $this->_dirtyFields['cta_label'] = true;
    }
    if (array_key_exists('closing', $values)) {
      $this->_dirtyFields['closing'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->detailsTable !== null) {
      $parts[] = [
        'name' => 'details_table',
        'contents' => json_encode($this->detailsTable),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->subject !== null) {
      $parts[] = [
        'name' => 'subject',
        'contents' => json_encode($this->subject),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->heading !== null) {
      $parts[] = [
        'name' => 'heading',
        'contents' => json_encode($this->heading),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->greeting !== null) {
      $parts[] = [
        'name' => 'greeting',
        'contents' => json_encode($this->greeting),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->intro !== null) {
      $parts[] = [
        'name' => 'intro',
        'contents' => json_encode($this->intro),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->body !== null) {
      $parts[] = [
        'name' => 'body',
        'contents' => json_encode($this->body),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->ctaLabel !== null) {
      $parts[] = [
        'name' => 'cta_label',
        'contents' => json_encode($this->ctaLabel),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->closing !== null) {
      $parts[] = [
        'name' => 'closing',
        'contents' => json_encode($this->closing),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->detailsTable ?? [] as $item) {
      $item->validate();
    }
  }
}
