<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\OutboundCampaigns\Leads\Requests;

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
class AddLeadsRequest extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\SubmitCampaignRecipient[]
   * Who to add. A recipient whose `id` the campaign already has is skipped, so retrying a request with ids is safe. Recipients without an `id` are always added.
   */
  #[
    JsonProperty('recipients', required: true),
    ArrayType([\ElevenLabs\Types\SubmitCampaignRecipient::class])
  ]
  public array $recipients;

  /**
   * @param array{
   *   recipients: \ElevenLabs\Types\SubmitCampaignRecipient[],
   * } $values
   */
  public function __construct(array $values)
  {
    $this->recipients = $values['recipients'];

    $this->_dirtyFields = [
      'recipients' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'recipients',
      'contents' => json_encode($this->recipients),
      'headers' => ['Content-Type' => 'application/json']
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->recipients as $item) {
      $item->validate();
    }
    Validator::validateArray($this->recipients, 'recipients', minItems: 1, maxItems: 10000);
  }
}
