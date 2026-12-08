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
class KeytermsUpdated extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\KeytermsUpdatedMessageType>
   */
  #[JsonProperty('message_type')]
  public ?string $messageType;

  /**
   * Zero-based audio channel index, present on multichannel sessions.
   */
  #[JsonProperty('channel_index')]
  public ?int $channelIndex;

  #[JsonProperty('keyterm_count', required: true)]
  public int $keytermCount;

  /**
   * @param array{
   *   keytermCount: int,
   *   messageType?: ?value-of<\ElevenLabs\Types\KeytermsUpdatedMessageType>,
   *   channelIndex?: ?int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->messageType = $values['messageType'] ?? 'keyterms_updated';
    $this->channelIndex = $values['channelIndex'] ?? null;
    $this->keytermCount = $values['keytermCount'];

    $this->_dirtyFields = [
      'keyterm_count' => true
    ];
    if (array_key_exists('messageType', $values)) {
      $this->_dirtyFields['message_type'] = true;
    }
    if (array_key_exists('channelIndex', $values)) {
      $this->_dirtyFields['channel_index'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->messageType !== null) {
      $parts[] = [
        'name' => 'message_type',
        'contents' => $this->messageType
      ];
    }

    if ($this->channelIndex !== null) {
      $parts[] = [
        'name' => 'channel_index',
        'contents' => (string) $this->channelIndex
      ];
    }

    $parts[] = [
      'name' => 'keyterm_count',
      'contents' => (string) $this->keytermCount
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
