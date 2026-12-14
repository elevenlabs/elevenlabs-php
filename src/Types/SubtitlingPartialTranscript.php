<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class SubtitlingPartialTranscript extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\SubtitlingPartialTranscriptMessageType>
   */
  #[JsonProperty('message_type', required: true)]
  public string $messageType;

  #[JsonProperty('text', required: true)]
  public string $text;

  /**
   * The language of the speech so far in the current segment. Null until the text is long enough to tell and the same language has been seen on consecutive partials. The final transcript's language_code is authoritative.
   */
  #[JsonProperty('language_code')]
  public ?string $languageCode;

  /**
   * @param array{
   *   messageType: value-of<\ElevenLabs\Types\SubtitlingPartialTranscriptMessageType>,
   *   text: string,
   *   languageCode?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->messageType = $values['messageType'];
    $this->text = $values['text'];
    $this->languageCode = $values['languageCode'] ?? null;

    $this->_dirtyFields = [
      'message_type' => true,
      'text' => true
    ];
    if (array_key_exists('languageCode', $values)) {
      $this->_dirtyFields['language_code'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'message_type',
      'contents' => $this->messageType
    ];

    $parts[] = [
      'name' => 'text',
      'contents' => $this->text
    ];

    if ($this->languageCode !== null) {
      $parts[] = [
        'name' => 'language_code',
        'contents' => $this->languageCode
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
