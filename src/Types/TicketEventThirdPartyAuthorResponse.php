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
class TicketEventThirdPartyAuthorResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('id', required: true)]
  public string $id;

  #[JsonProperty('first_name', required: true)]
  public ?string $firstName;

  #[JsonProperty('last_name', required: true)]
  public ?string $lastName;

  #[JsonProperty('full_name', required: true)]
  public ?string $fullName;

  #[JsonProperty('email', required: true)]
  public ?string $email;

  /**
   * @var value-of<\ElevenLabs\Types\TicketEventThirdPartyAuthorResponseType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  /**
   * @param array{
   *   id: string,
   *   firstName: ?string,
   *   lastName: ?string,
   *   fullName: ?string,
   *   email: ?string,
   *   type: value-of<\ElevenLabs\Types\TicketEventThirdPartyAuthorResponseType>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->id = $values['id'];
    $this->firstName = $values['firstName'];
    $this->lastName = $values['lastName'];
    $this->fullName = $values['fullName'];
    $this->email = $values['email'];
    $this->type = $values['type'];

    $this->_dirtyFields = [
      'id' => true,
      'first_name' => true,
      'last_name' => true,
      'full_name' => true,
      'email' => true,
      'type' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'id',
      'contents' => $this->id
    ];

    $parts[] = [
      'name' => 'first_name',
      'contents' => $this->firstName
    ];

    $parts[] = [
      'name' => 'last_name',
      'contents' => $this->lastName
    ];

    $parts[] = [
      'name' => 'full_name',
      'contents' => $this->fullName
    ];

    $parts[] = [
      'name' => 'email',
      'contents' => $this->email
    ];

    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
