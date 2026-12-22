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
class ReceptionConversationKnowledgeGap extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('knowledge_gap_id', required: true)]
  public string $knowledgeGapId;

  /**
   * What the caller asked that the receptionist could not answer.
   */
  #[JsonProperty('question', required: true)]
  public string $question;

  #[JsonProperty('answer', required: true)]
  public string $answer;

  /**
   * @var value-of<\ElevenLabs\Types\ReceptionKnowledgeGapStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  #[JsonProperty('created_at_unix', required: true)]
  public int $createdAtUnix;

  /**
   * @param array{
   *   knowledgeGapId: string,
   *   question: string,
   *   answer: string,
   *   status: value-of<\ElevenLabs\Types\ReceptionKnowledgeGapStatus>,
   *   createdAtUnix: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->knowledgeGapId = $values['knowledgeGapId'];
    $this->question = $values['question'];
    $this->answer = $values['answer'];
    $this->status = $values['status'];
    $this->createdAtUnix = $values['createdAtUnix'];

    $this->_dirtyFields = [
      'knowledge_gap_id' => true,
      'question' => true,
      'answer' => true,
      'status' => true,
      'created_at_unix' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'knowledge_gap_id',
      'contents' => $this->knowledgeGapId
    ];

    $parts[] = [
      'name' => 'question',
      'contents' => $this->question
    ];

    $parts[] = [
      'name' => 'answer',
      'contents' => $this->answer
    ];

    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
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
