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
class ReceptionConversationCallerMessage extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('message_id', required: true)]
  public string $messageId;

  #[JsonProperty('body', required: true)]
  public string $body;

  #[JsonProperty('from_name', required: true)]
  public string $fromName;

  #[JsonProperty('from_phone', required: true)]
  public string $fromPhone;

  #[JsonProperty('phone_verified', required: true)]
  public bool $phoneVerified;

  /**
   * What kind of message this is, e.g. Job request.
   */
  #[JsonProperty('label', required: true)]
  public string $label;

  /**
   * @var value-of<\ElevenLabs\Types\PriorityIntent>
   */
  #[JsonProperty('priority', required: true)]
  public string $priority;

  #[JsonProperty('created_at_unix', required: true)]
  public int $createdAtUnix;

  /**
   * @param array{
   *   messageId: string,
   *   body: string,
   *   fromName: string,
   *   fromPhone: string,
   *   phoneVerified: bool,
   *   label: string,
   *   priority: value-of<\ElevenLabs\Types\PriorityIntent>,
   *   createdAtUnix: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->messageId = $values['messageId'];
    $this->body = $values['body'];
    $this->fromName = $values['fromName'];
    $this->fromPhone = $values['fromPhone'];
    $this->phoneVerified = $values['phoneVerified'];
    $this->label = $values['label'];
    $this->priority = $values['priority'];
    $this->createdAtUnix = $values['createdAtUnix'];

    $this->_dirtyFields = [
      'message_id' => true,
      'body' => true,
      'from_name' => true,
      'from_phone' => true,
      'phone_verified' => true,
      'label' => true,
      'priority' => true,
      'created_at_unix' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'message_id',
      'contents' => $this->messageId
    ];

    $parts[] = [
      'name' => 'body',
      'contents' => $this->body
    ];

    $parts[] = [
      'name' => 'from_name',
      'contents' => $this->fromName
    ];

    $parts[] = [
      'name' => 'from_phone',
      'contents' => $this->fromPhone
    ];

    $parts[] = [
      'name' => 'phone_verified',
      'contents' => $this->phoneVerified ? 'true' : 'false'
    ];

    $parts[] = [
      'name' => 'label',
      'contents' => $this->label
    ];

    $parts[] = [
      'name' => 'priority',
      'contents' => $this->priority
    ];

    $parts[] = [
      'name' => 'created_at_unix',
      'contents' => (string) $this->createdAtUnix
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
