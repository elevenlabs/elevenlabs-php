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
class TicketRequesterBySlackRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\TicketRequesterBySlackRequestType>
   */
  #[JsonProperty('type')]
  public ?string $type;

  #[JsonProperty('team_id', required: true)]
  public string $teamId;

  #[JsonProperty('user_id', required: true)]
  public string $userId;

  #[JsonProperty('full_name')]
  public ?string $fullName;

  /**
   * @param array{
   *   teamId: string,
   *   userId: string,
   *   type?: ?value-of<\ElevenLabs\Types\TicketRequesterBySlackRequestType>,
   *   fullName?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'] ?? 'slack';
    $this->teamId = $values['teamId'];
    $this->userId = $values['userId'];
    $this->fullName = $values['fullName'] ?? null;

    $this->_dirtyFields = [
      'team_id' => true,
      'user_id' => true
    ];
    if (array_key_exists('type', $values)) {
      $this->_dirtyFields['type'] = true;
    }
    if (array_key_exists('fullName', $values)) {
      $this->_dirtyFields['full_name'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->type !== null) {
      $parts[] = [
        'name' => 'type',
        'contents' => $this->type
      ];
    }

    $parts[] = [
      'name' => 'team_id',
      'contents' => $this->teamId
    ];

    $parts[] = [
      'name' => 'user_id',
      'contents' => $this->userId
    ];

    if ($this->fullName !== null) {
      $parts[] = [
        'name' => 'full_name',
        'contents' => $this->fullName
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->teamId, 'team_id', minLength: 1);
    Validator::validateString($this->userId, 'user_id', minLength: 1);
    Validator::validateString($this->fullName, 'full_name', minLength: 1);
  }
}
