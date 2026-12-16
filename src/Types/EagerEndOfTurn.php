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
class EagerEndOfTurn extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\EagerEndOfTurnMessageType>
   */
  #[JsonProperty('message_type')]
  public ?string $messageType;

  /**
   * Zero-based audio channel index, present on multichannel sessions.
   */
  #[JsonProperty('channel_index')]
  public ?int $channelIndex;

  #[JsonProperty('text', required: true)]
  public string $text;

  #[JsonProperty('turn_probability', required: true)]
  public float $turnProbability;

  /**
   * @param array{
   *   text: string,
   *   turnProbability: float,
   *   messageType?: ?value-of<\ElevenLabs\Types\EagerEndOfTurnMessageType>,
   *   channelIndex?: ?int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->messageType = $values['messageType'] ?? 'eager_end_of_turn';
    $this->channelIndex = $values['channelIndex'] ?? null;
    $this->text = $values['text'];
    $this->turnProbability = $values['turnProbability'];

    $this->_dirtyFields = [
      'text' => true,
      'turn_probability' => true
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
      'name' => 'text',
      'contents' => $this->text
    ];

    $parts[] = [
      'name' => 'turn_probability',
      'contents' => (string) $this->turnProbability
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
