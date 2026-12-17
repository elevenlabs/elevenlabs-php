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
class EndProcedureToolResultSuccessModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\EndProcedureToolResultSuccessModelResultType>
   */
  #[JsonProperty('result_type')]
  public ?string $resultType;

  /**
   * @var ?value-of<\ElevenLabs\Types\EndProcedureToolResultSuccessModelStatus>
   */
  #[JsonProperty('status')]
  public ?string $status;

  #[JsonProperty('procedure_id', required: true)]
  public string $procedureId;

  #[JsonProperty('procedure_name', required: true)]
  public string $procedureName;

  /**
   * @var ?value-of<\ElevenLabs\Types\EndProcedureCompletionBehavior>
   */
  #[JsonProperty('completion_behavior')]
  public ?string $completionBehavior;

  #[JsonProperty('message')]
  public ?string $message;

  /**
   * @param array{
   *   procedureId: string,
   *   procedureName: string,
   *   resultType?: ?value-of<\ElevenLabs\Types\EndProcedureToolResultSuccessModelResultType>,
   *   status?: ?value-of<\ElevenLabs\Types\EndProcedureToolResultSuccessModelStatus>,
   *   completionBehavior?: ?value-of<\ElevenLabs\Types\EndProcedureCompletionBehavior>,
   *   message?: ?string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->resultType = $values['resultType'] ?? 'end_procedure_success';
    $this->status = $values['status'] ?? 'success';
    $this->procedureId = $values['procedureId'];
    $this->procedureName = $values['procedureName'];
    $this->completionBehavior = $values['completionBehavior'] ?? null;
    $this->message = $values['message'] ?? null;

    $this->_dirtyFields = [
      'procedure_id' => true,
      'procedure_name' => true
    ];
    if (array_key_exists('resultType', $values)) {
      $this->_dirtyFields['result_type'] = true;
    }
    if (array_key_exists('status', $values)) {
      $this->_dirtyFields['status'] = true;
    }
    if (array_key_exists('completionBehavior', $values)) {
      $this->_dirtyFields['completion_behavior'] = true;
    }
    if (array_key_exists('message', $values)) {
      $this->_dirtyFields['message'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->resultType !== null) {
      $parts[] = [
        'name' => 'result_type',
        'contents' => $this->resultType
      ];
    }

    if ($this->status !== null) {
      $parts[] = [
        'name' => 'status',
        'contents' => $this->status
      ];
    }

    $parts[] = [
      'name' => 'procedure_id',
      'contents' => $this->procedureId
    ];

    $parts[] = [
      'name' => 'procedure_name',
      'contents' => $this->procedureName
    ];

    if ($this->completionBehavior !== null) {
      $parts[] = [
        'name' => 'completion_behavior',
        'contents' => $this->completionBehavior
      ];
    }

    if ($this->message !== null) {
      $parts[] = [
        'name' => 'message',
        'contents' => $this->message
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
