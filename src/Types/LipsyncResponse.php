<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\Date;
use DateTime;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class LipsyncResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Unique identifier of the lipsync job.
   */
  #[JsonProperty('lipsync_id', required: true)]
  public string $lipsyncId;

  /**
   * @var value-of<\ElevenLabs\Types\LipsyncResponseStatus>
   * `preparing` while the media is fetched and prepared, `queued` while it waits for a lipsync worker, `processing` while it is lipsynced, `completed` once the lipsynced video is ready, `rejected` when the source can't be lipsynced (too long, no audio, unreadable), or `failed`.
   */
  #[JsonProperty('status', required: true)]
  public string $status;

  /**
   * Identifier of the lipsync model used for the job.
   */
  #[JsonProperty('model_id', required: true)]
  public string $modelId;

  /**
   * The `reference` passed at creation, echoed verbatim.
   */
  #[JsonProperty('reference')]
  public ?string $reference;

  /**
   * Duration of the source video, in seconds; `null` until the video has been processed.
   */
  #[JsonProperty('duration_s')]
  public ?float $durationS;

  /**
   * Signed output URLs; `null` unless `status` is `completed`.
   */
  #[JsonProperty('outputs')]
  public ?\ElevenLabs\Types\LipsyncOutputs $outputs;

  /**
   * Why the job failed; `null` unless `status` is `failed` or `rejected`.
   */
  #[JsonProperty('error')]
  public ?\ElevenLabs\Types\DubbingErrorResponse $error;

  /**
   * When the job was created.
   */
  #[JsonProperty('created_at', required: true), Date(Date::TYPE_DATETIME)]
  public DateTime $createdAt;

  /**
   * When the job completed or failed; `null` while it is in progress.
   */
  #[JsonProperty('completed_at'), Date(Date::TYPE_DATETIME)]
  public ?DateTime $completedAt;

  /**
   * When the job and its output are scheduled for deletion; from then on the job can no longer be fetched. `null` while it is in progress.
   */
  #[JsonProperty('expires_at'), Date(Date::TYPE_DATETIME)]
  public ?DateTime $expiresAt;

  /**
   * @param array{
   *   lipsyncId: string,
   *   status: value-of<\ElevenLabs\Types\LipsyncResponseStatus>,
   *   modelId: string,
   *   createdAt: DateTime,
   *   reference?: ?string,
   *   durationS?: ?float,
   *   outputs?: ?\ElevenLabs\Types\LipsyncOutputs,
   *   error?: ?\ElevenLabs\Types\DubbingErrorResponse,
   *   completedAt?: ?DateTime,
   *   expiresAt?: ?DateTime,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->lipsyncId = $values['lipsyncId'];
    $this->status = $values['status'];
    $this->modelId = $values['modelId'];
    $this->reference = $values['reference'] ?? null;
    $this->durationS = $values['durationS'] ?? null;
    $this->outputs = $values['outputs'] ?? null;
    $this->error = $values['error'] ?? null;
    $this->createdAt = $values['createdAt'];
    $this->completedAt = $values['completedAt'] ?? null;
    $this->expiresAt = $values['expiresAt'] ?? null;

    $this->_dirtyFields = [
      'lipsync_id' => true,
      'status' => true,
      'model_id' => true,
      'created_at' => true
    ];
    if (array_key_exists('reference', $values)) {
      $this->_dirtyFields['reference'] = true;
    }
    if (array_key_exists('durationS', $values)) {
      $this->_dirtyFields['duration_s'] = true;
    }
    if (array_key_exists('outputs', $values)) {
      $this->_dirtyFields['outputs'] = true;
    }
    if (array_key_exists('error', $values)) {
      $this->_dirtyFields['error'] = true;
    }
    if (array_key_exists('completedAt', $values)) {
      $this->_dirtyFields['completed_at'] = true;
    }
    if (array_key_exists('expiresAt', $values)) {
      $this->_dirtyFields['expires_at'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'lipsync_id',
      'contents' => $this->lipsyncId
    ];

    $parts[] = [
      'name' => 'status',
      'contents' => $this->status
    ];

    $parts[] = [
      'name' => 'model_id',
      'contents' => $this->modelId
    ];

    if ($this->reference !== null) {
      $parts[] = [
        'name' => 'reference',
        'contents' => $this->reference
      ];
    }

    if ($this->durationS !== null) {
      $parts[] = [
        'name' => 'duration_s',
        'contents' => (string) $this->durationS
      ];
    }

    if ($this->outputs !== null) {
      $parts[] = [
        'name' => 'outputs',
        'contents' => json_encode($this->outputs),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    if ($this->error !== null) {
      $parts[] = [
        'name' => 'error',
        'contents' => json_encode($this->error),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    $parts[] = [
      'name' => 'created_at',
      'contents' => $this->createdAt
    ];

    if ($this->completedAt !== null) {
      $parts[] = [
        'name' => 'completed_at',
        'contents' => $this->completedAt
      ];
    }

    if ($this->expiresAt !== null) {
      $parts[] = [
        'name' => 'expires_at',
        'contents' => $this->expiresAt
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
    $this->outputs?->validate();
    $this->error?->validate();
  }
}
