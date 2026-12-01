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
class SipColdConferenceTransferConfigOutput extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\SipColdConferenceTransferConfigOutputCustomSipHeadersItem[]
   * Custom SIP headers to include when transferring the call. Each header can be either a static value or a dynamic variable reference.
   */
  #[
    JsonProperty('custom_sip_headers', required: true),
    ArrayType([\ElevenLabs\Types\SipColdConferenceTransferConfigOutputCustomSipHeadersItem::class])
  ]
  public array $customSipHeaders;

  #[JsonProperty('transfer_destination', required: true)]
  public \ElevenLabs\Types\SipColdConferenceTransferConfigOutputTransferDestination $transferDestination;

  /**
   * @var value-of<\ElevenLabs\Types\SipColdConferenceTransferConfigOutputType>
   */
  #[JsonProperty('type', required: true)]
  public string $type;

  /**
   * @param array{
   *   customSipHeaders: \ElevenLabs\Types\SipColdConferenceTransferConfigOutputCustomSipHeadersItem[],
   *   transferDestination: \ElevenLabs\Types\SipColdConferenceTransferConfigOutputTransferDestination,
   *   type: value-of<\ElevenLabs\Types\SipColdConferenceTransferConfigOutputType>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->customSipHeaders = $values['customSipHeaders'];
    $this->transferDestination = $values['transferDestination'];
    $this->type = $values['type'];

    $this->_dirtyFields = [
      'custom_sip_headers' => true,
      'transfer_destination' => true,
      'type' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'custom_sip_headers',
      'contents' => json_encode($this->customSipHeaders),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'transfer_destination',
      'contents' => json_encode($this->transferDestination),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'type',
      'contents' => $this->type
    ];

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateArray($this->customSipHeaders, 'custom_sip_headers', maxItems: 20);
  }
}
