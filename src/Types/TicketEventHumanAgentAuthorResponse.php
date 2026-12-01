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
class TicketEventHumanAgentAuthorResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\TicketEventHumanAgentAuthorResponseType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  #[JsonProperty('id', required: true)]
  public string $id;

  #[JsonProperty('name', required: true)]
  public ?string $name;

  #[JsonProperty('email', required: true)]
  public ?string $email;

  /**
   * @param array{
   *   type: value-of<\ElevenLabs\Types\TicketEventHumanAgentAuthorResponseType>,
   *   id: string,
   *   name: ?string,
   *   email: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'];
    $this->id = $values['id'];
    $this->name = $values['name'];
    $this->email = $values['email'];

    $this->_dirtyFields = [
      'type' => true,
      'id' => true,
      'name' => true,
      'email' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    $parts[] = [
      'name' => 'id',
      'contents' => $this->id
    ];

    $parts[] = [
      'name' => 'name',
      'contents' => $this->name
    ];

    $parts[] = [
      'name' => 'email',
      'contents' => $this->email
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
