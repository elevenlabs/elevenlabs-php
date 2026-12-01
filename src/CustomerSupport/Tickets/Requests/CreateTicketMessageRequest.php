<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Tickets\Requests;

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
class CreateTicketMessageRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('author', required: true)]
  public \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketMessageRequestAuthor $author;

  #[JsonProperty('body', required: true)]
  public string $body;

  /**
   * @var value-of<\ElevenLabs\Types\TicketEventVisibility>
   */
  #[JsonProperty('visibility', required: true)]
  public string $visibility;

  /**
   * @var ?value-of<\ElevenLabs\Types\TicketStatus>
   */
  #[JsonProperty('status')]
  public ?string $status;

  /**
   * @param array{
   *   author: \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketMessageRequestAuthor,
   *   body: string,
   *   visibility: value-of<\ElevenLabs\Types\TicketEventVisibility>,
   *   status?: ?value-of<\ElevenLabs\Types\TicketStatus>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->author = $values['author'];
    $this->body = $values['body'];
    $this->visibility = $values['visibility'];
    $this->status = $values['status'] ?? null;

    $this->_dirtyFields = [
      'author' => true,
      'body' => true,
      'visibility' => true
    ];
    if (array_key_exists('status', $values)) {
      $this->_dirtyFields['status'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'author',
      'contents' => json_encode($this->author),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'body',
      'contents' => $this->body
    ];

    $parts[] = [
      'name' => 'visibility',
      'contents' => $this->visibility
    ];

    if ($this->status !== null) {
      $parts[] = [
        'name' => 'status',
        'contents' => $this->status
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateString($this->body, 'body', minLength: 1);
  }
}
