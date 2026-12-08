<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;
use ElevenLabs\Utils\Validator;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class MergeAgentIssuesRequestModel extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var string[]
   * Open issues of the same agent to fold into this one. They are kept with status 'merged', pointing at this issue.
   */
  #[JsonProperty('source_issue_ids', required: true), ArrayType(['string'])]
  public array $sourceIssueIds;

  /**
   * @var string[]|null
   * Deprecated: use `source_issue_ids`.
   */
  #[JsonProperty('source_ticket_ids'), ArrayType(['string'])]
  public ?array $sourceTicketIds;

  /**
   * @param array{
   *   sourceIssueIds: string[],
   *   sourceTicketIds?: string[]|null,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->sourceIssueIds = $values['sourceIssueIds'];
    $this->sourceTicketIds = $values['sourceTicketIds'] ?? null;

    $this->_dirtyFields = [
      'source_issue_ids' => true
    ];
    if (array_key_exists('sourceTicketIds', $values)) {
      $this->_dirtyFields['source_ticket_ids'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    foreach ($this->sourceIssueIds as $item) {
      $parts[] = [
        'name' => 'source_issue_ids',
        'contents' => $item
      ];
    }

    if ($this->sourceTicketIds !== null) {
      foreach ($this->sourceTicketIds ?? [] as $item) {
        $parts[] = [
          'name' => 'source_ticket_ids',
          'contents' => $item
        ];
      }
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateArray($this->sourceIssueIds, 'source_issue_ids', minItems: 1, maxItems: 50);
  }
}
