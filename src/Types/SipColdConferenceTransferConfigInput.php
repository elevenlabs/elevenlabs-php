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
class SipColdConferenceTransferConfigInput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\SipColdConferenceTransferConfigInputCustomSipHeadersItem[]|null
   * Custom SIP headers to include when transferring the call. Each header can be either a static value or a dynamic variable reference.
   */
  #[
    JsonProperty('custom_sip_headers'),
    ArrayType([\ElevenLabs\Types\SipColdConferenceTransferConfigInputCustomSipHeadersItem::class])
  ]
  public ?array $customSipHeaders;

  #[JsonProperty('transfer_destination', required: true)]
  public \ElevenLabs\Types\SipColdConferenceTransferConfigInputTransferDestination $transferDestination;

  /**
   * @var ?value-of<\ElevenLabs\Types\SipColdConferenceTransferConfigInputType>
   */
  #[JsonProperty('type')]
  public ?string $type;

  /**
   * @param array{
   *   transferDestination: \ElevenLabs\Types\SipColdConferenceTransferConfigInputTransferDestination,
   *   customSipHeaders?: \ElevenLabs\Types\SipColdConferenceTransferConfigInputCustomSipHeadersItem[]|null,
   *   type?: ?value-of<\ElevenLabs\Types\SipColdConferenceTransferConfigInputType>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->customSipHeaders = $values['customSipHeaders'] ?? null;
    $this->transferDestination = $values['transferDestination'];
    $this->type = $values['type'] ?? 'sip_cold_conference_transfer';

    $this->_dirtyFields = [
      'transfer_destination' => true
    ];
    if (array_key_exists('customSipHeaders', $values)) {
      $this->_dirtyFields['custom_sip_headers'] = true;
    }
    if (array_key_exists('type', $values)) {
      $this->_dirtyFields['type'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->customSipHeaders !== null) {
      $parts[] = [
        'name' => 'custom_sip_headers',
        'contents' => json_encode($this->customSipHeaders),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    $parts[] = [
      'name' => 'transfer_destination',
      'contents' => json_encode($this->transferDestination),
      'headers' => ['Content-Type' => 'application/json']
    ];

    if ($this->type !== null) {
      $parts[] = [
        'name' => 'type',
        'contents' => $this->type
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateArray($this->customSipHeaders, 'custom_sip_headers', maxItems: 20);
  }
}
