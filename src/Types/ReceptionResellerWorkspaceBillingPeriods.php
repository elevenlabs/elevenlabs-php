<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ReceptionResellerWorkspaceBillingPeriods extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('workspace_id', required: true)]
  public string $workspaceId;

  #[JsonProperty('business_name', required: true)]
  public string $businessName;

  /**
   * @var array<string, string>|null
   * Your own key-value pairs for the workspace.
   */
  #[JsonProperty('metadata'), ArrayType(['string' => 'string'])]
  public ?array $metadata;

  /**
   * @var \ElevenLabs\Types\ReceptionResellerBillingPeriod[]
   * Closed periods, newest first.
   */
  #[
    JsonProperty('periods', required: true),
    ArrayType([\ElevenLabs\Types\ReceptionResellerBillingPeriod::class])
  ]
  public array $periods;

  /**
   * @param array{
   *   workspaceId: string,
   *   businessName: string,
   *   periods: \ElevenLabs\Types\ReceptionResellerBillingPeriod[],
   *   metadata?: array<string, string>|null,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->workspaceId = $values['workspaceId'];
    $this->businessName = $values['businessName'];
    $this->metadata = $values['metadata'] ?? null;
    $this->periods = $values['periods'];

    $this->_dirtyFields = [
      'workspace_id' => true,
      'business_name' => true,
      'periods' => true
    ];
    if (array_key_exists('metadata', $values)) {
      $this->_dirtyFields['metadata'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'workspace_id',
      'contents' => $this->workspaceId
    ];

    $parts[] = [
      'name' => 'business_name',
      'contents' => $this->businessName
    ];

    if ($this->metadata !== null) {
      $parts[] = [
        'name' => 'metadata',
        'contents' => json_encode($this->metadata),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    $parts[] = [
      'name' => 'periods',
      'contents' => json_encode($this->periods),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->periods as $item) {
      $item->validate();
    }
  }
}
