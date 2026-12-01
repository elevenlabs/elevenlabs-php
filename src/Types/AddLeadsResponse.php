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
class AddLeadsResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  #[JsonProperty('campaign', required: true)]
  public \ElevenLabs\Types\CampaignResponse $campaign;

  /**
   * Recipients the campaign didn't have yet.
   */
  #[JsonProperty('added', required: true)]
  public int $added;

  /**
   * @param array{
   *   campaign: \ElevenLabs\Types\CampaignResponse,
   *   added: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->campaign = $values['campaign'];
    $this->added = $values['added'];

    $this->_dirtyFields = [
      'campaign' => true,
      'added' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'campaign',
      'contents' => json_encode($this->campaign),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'added',
      'contents' => (string) $this->added
    ];

    return $parts;
  }

  public function validate(): void
  {
    $this->campaign->validate();
  }
}
