<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\WelcomeEmail\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * A partner's welcome copy; subject, heading and button label cannot be blank.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ResellerWelcomeCopyRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Reception\WelcomeEmail\Types\UpdateWelcomeEmailRequestLanguage>
   */
  public ?string $language;

  /**
   * @var \ElevenLabs\Types\BookingDetailRow[]|null
   */
  #[JsonProperty('details_table'), ArrayType([\ElevenLabs\Types\BookingDetailRow::class])]
  public ?array $detailsTable;

  /**
   * @var \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestSubjectItem[]|null
   */
  #[
    JsonProperty('subject'),
    ArrayType([
      \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestSubjectItem::class
    ])
  ]
  public ?array $subject;

  /**
   * @var \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestHeadingItem[]|null
   */
  #[
    JsonProperty('heading'),
    ArrayType([
      \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestHeadingItem::class
    ])
  ]
  public ?array $heading;

  /**
   * @var \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestGreetingItem[]|null
   */
  #[
    JsonProperty('greeting'),
    ArrayType([
      \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestGreetingItem::class
    ])
  ]
  public ?array $greeting;

  /**
   * @var \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestIntroItem[]|null
   */
  #[
    JsonProperty('intro'),
    ArrayType([\ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestIntroItem::class])
  ]
  public ?array $intro;

  /**
   * @var \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestBodyItem[]|null
   */
  #[
    JsonProperty('body'),
    ArrayType([\ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestBodyItem::class])
  ]
  public ?array $body;

  /**
   * @var \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestCtaLabelItem[]|null
   */
  #[
    JsonProperty('cta_label'),
    ArrayType([
      \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestCtaLabelItem::class
    ])
  ]
  public ?array $ctaLabel;

  /**
   * @var \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestClosingItem[]|null
   */
  #[
    JsonProperty('closing'),
    ArrayType([
      \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestClosingItem::class
    ])
  ]
  public ?array $closing;

  /**
   * @param array{
   *   language?: ?value-of<\ElevenLabs\Reception\WelcomeEmail\Types\UpdateWelcomeEmailRequestLanguage>,
   *   detailsTable?: \ElevenLabs\Types\BookingDetailRow[]|null,
   *   subject?: \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestSubjectItem[]|null,
   *   heading?: \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestHeadingItem[]|null,
   *   greeting?: \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestGreetingItem[]|null,
   *   intro?: \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestIntroItem[]|null,
   *   body?: \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestBodyItem[]|null,
   *   ctaLabel?: \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestCtaLabelItem[]|null,
   *   closing?: \ElevenLabs\Reception\WelcomeEmail\Types\ResellerWelcomeCopyRequestClosingItem[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->language = $values['language'] ?? null;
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
    Validator::validateArray($this->detailsTable, 'details_table', maxItems: 10);
    Validator::validateArray($this->subject, 'subject', maxItems: 50);
    Validator::validateArray($this->heading, 'heading', maxItems: 50);
    Validator::validateArray($this->greeting, 'greeting', maxItems: 50);
    Validator::validateArray($this->intro, 'intro', maxItems: 50);
    Validator::validateArray($this->body, 'body', maxItems: 50);
    Validator::validateArray($this->ctaLabel, 'cta_label', maxItems: 50);
    Validator::validateArray($this->closing, 'closing', maxItems: 50);
  }
}
