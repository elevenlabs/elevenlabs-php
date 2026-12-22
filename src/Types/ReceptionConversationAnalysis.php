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
class ReceptionConversationAnalysis extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('title', required: true)]
  public ?string $title;

  #[JsonProperty('summary', required: true)]
  public ?string $summary;

  /**
   * What the caller wanted, e.g. Book Appointment.
   */
  #[JsonProperty('intent', required: true)]
  public ?string $intent;

  /**
   * @var ?value-of<\ElevenLabs\Types\PriorityIntent>
   */
  #[JsonProperty('priority', required: true)]
  public ?string $priority;

  /**
   * As the app's Spam view shows it: the owner's own decision when they made one, else the call analysis', which never counts an emergency or a call that produced a booking, order or quote.
   */
  #[JsonProperty('is_spam', required: true)]
  public bool $isSpam;

  /**
   * @param array{
   *   title: ?string,
   *   summary: ?string,
   *   intent: ?string,
   *   priority: ?value-of<\ElevenLabs\Types\PriorityIntent>,
   *   isSpam: bool,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->title = $values['title'];
    $this->summary = $values['summary'];
    $this->intent = $values['intent'];
    $this->priority = $values['priority'];
    $this->isSpam = $values['isSpam'];

    $this->_dirtyFields = [
      'title' => true,
      'summary' => true,
      'intent' => true,
      'priority' => true,
      'is_spam' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'title',
      'contents' => $this->title
    ];

    $parts[] = [
      'name' => 'summary',
      'contents' => $this->summary
    ];

    $parts[] = [
      'name' => 'intent',
      'contents' => $this->intent
    ];

    $parts[] = [
      'name' => 'priority',
      'contents' => $this->priority
    ];

    $parts[] = [
      'name' => 'is_spam',
      'contents' => $this->isSpam ? 'true' : 'false'
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
