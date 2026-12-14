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
class PostCallWebhookDelivery extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var value-of<\ElevenLabs\Types\PostCallWebhookDeliveryStatus>
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  /**
   * @var ?value-of<\ElevenLabs\Types\PostCallWebhookDeliveryReason>
   * Why the webhook was skipped or its last attempt failed.
   */
  #[JsonProperty('reason', required: true)]
  public ?string $reason;

  /**
   * The status code the endpoint answered with.
   */
  #[JsonProperty('http_status_code', required: true)]
  public ?int $httpStatusCode;

  /**
   * The webhook the event is sent to; unset when none is configured.
   */
  #[JsonProperty('webhook_id', required: true)]
  public ?string $webhookId;

  /**
   * Number of the latest delivery attempt, including a retry skipped or failed before sending; 0 when the first attempt was skipped or failed before sending.
   */
  #[JsonProperty('attempts', required: true)]
  public int $attempts;

  /**
   * When this status was recorded.
   */
  #[JsonProperty('updated_at_unix_secs', required: true)]
  public int $updatedAtUnixSecs;

  /**
   * @param array{
   *   status: value-of<\ElevenLabs\Types\PostCallWebhookDeliveryStatus>,
   *   reason: ?value-of<\ElevenLabs\Types\PostCallWebhookDeliveryReason>,
   *   httpStatusCode: ?int,
   *   webhookId: ?string,
   *   attempts: int,
   *   updatedAtUnixSecs: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->status = $values['status'];
    $this->reason = $values['reason'];
    $this->httpStatusCode = $values['httpStatusCode'];
    $this->webhookId = $values['webhookId'];
    $this->attempts = $values['attempts'];
    $this->updatedAtUnixSecs = $values['updatedAtUnixSecs'];

    $this->_dirtyFields = [
      'status' => true,
      'reason' => true,
      'http_status_code' => true,
      'webhook_id' => true,
      'attempts' => true,
      'updated_at_unix_secs' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
    ];

    $parts[] = [
      'name' => 'reason',
      'contents' => $this->reason
    ];

    $parts[] = [
      'name' => 'http_status_code',
      'contents' => (string) $this->httpStatusCode
    ];

    $parts[] = [
      'name' => 'webhook_id',
      'contents' => $this->webhookId
    ];

    $parts[] = [
      'name' => 'attempts',
      'contents' => (string) $this->attempts
    ];

    $parts[] = [
      'name' => 'updated_at_unix_secs',
      'contents' => (string) $this->updatedAtUnixSecs
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
