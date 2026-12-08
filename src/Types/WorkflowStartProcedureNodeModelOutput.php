<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * Starts one procedure when the workflow reaches it.
 *
 * A freeform procedure is injected and traversal continues along the node's
 * outgoing edges in the same turn. A structured procedure transfers into its
 * compiled island with this node as the return node; when it ends, the
 * workflow runner hosts this node and evaluates its outgoing edges.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class WorkflowStartProcedureNodeModelOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\WorkflowStartProcedureNodeModelOutputType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  /**
   * Human-readable label for the node used throughout the UI.
   */
  #[JsonProperty('label', required: true)]
  public ?string $label;

  #[JsonProperty('position', required: true)]
  public \ElevenLabs\Types\PositionOutput $position;

  /**
   * @var string[]
   * The ids of outgoing edges in the order they should be evaluated.
   */
  #[JsonProperty('edge_order', required: true), ArrayType(['string'])]
  public array $edgeOrder;

  /**
   * ID of the procedure to start when the workflow reaches this node.
   */
  #[JsonProperty('procedure_id', required: true)]
  public string $procedureId;

  /**
   * @param array{
   *   type: value-of<\ElevenLabs\Types\WorkflowStartProcedureNodeModelOutputType>,
   *   label: ?string,
   *   position: \ElevenLabs\Types\PositionOutput,
   *   edgeOrder: string[],
   *   procedureId: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->type = $values['type'];
    $this->label = $values['label'];
    $this->position = $values['position'];
    $this->edgeOrder = $values['edgeOrder'];
    $this->procedureId = $values['procedureId'];

    $this->_dirtyFields = [
      'type' => true,
      'label' => true,
      'position' => true,
      'edge_order' => true,
      'procedure_id' => true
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
      'name' => 'label',
      'contents' => $this->label
    ];

    $parts[] = [
      'name' => 'position',
      'contents' => json_encode($this->position),
      'headers' => ['Content-Type' => 'application/json']
    ];

    foreach ($this->edgeOrder as $item) {
      $parts[] = [
        'name' => 'edge_order',
        'contents' => $item
      ];
    }

    $parts[] = [
      'name' => 'procedure_id',
      'contents' => $this->procedureId
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->position->validate();
    Validator::validateString($this->procedureId, 'procedure_id', minLength: 1);
  }
}
