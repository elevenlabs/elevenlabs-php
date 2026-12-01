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
class StopConversationTurnRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * The turn to stop. If you omit it, the endpoint stops the latest turn of the conversation. Send it so that a late stop cannot stop a newer turn.
   */
  #[JsonProperty('turn_id')]
  public ?string $turnId;

  /**
   * @param array{
   *   turnId?: ?string,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->turnId = $values['turnId'] ?? null;

    if (array_key_exists('turnId', $values)) {
      $this->_dirtyFields['turn_id'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->turnId !== null) {
      $parts[] = [
        'name' => 'turn_id',
        'contents' => $this->turnId
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->turnId, 'turn_id', maxLength: 20, pattern: '^[1-9][0-9]*$');
  }
}
