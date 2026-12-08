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
class KeytermsUpdateRejected extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\KeytermsUpdateRejectedMessageType>
   */
  #[JsonProperty('message_type')]
  public ?string $messageType;

  /**
   * Zero-based audio channel index, present on multichannel sessions.
   */
  #[JsonProperty('channel_index')]
  public ?int $channelIndex;

  /**
   * @var value-of<\ElevenLabs\Types\KeytermsUpdateRejectedReason>
   */
  #[JsonProperty('reason', required: true)]
  public string $reason;

  #[JsonProperty('detail', required: true)]
  public string $detail;

  /**
   * @param array{
   *   reason: value-of<\ElevenLabs\Types\KeytermsUpdateRejectedReason>,
   *   detail: string,
   *   messageType?: ?value-of<\ElevenLabs\Types\KeytermsUpdateRejectedMessageType>,
   *   channelIndex?: ?int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->messageType = $values['messageType'] ?? 'keyterms_update_rejected';
    $this->channelIndex = $values['channelIndex'] ?? null;
    $this->reason = $values['reason'];
    $this->detail = $values['detail'];

    $this->_dirtyFields = [
      'reason' => true,
      'detail' => true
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
      'name' => 'reason',
      'contents' => $this->reason
    ];

    $parts[] = [
      'name' => 'detail',
      'contents' => $this->detail
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
