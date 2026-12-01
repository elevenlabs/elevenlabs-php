<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * Request body for the Creatify Aurora 2.0 lipsync video model.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class CreatifyAurora2Request extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Include to send the generation's result to the workspace's configured flows webhooks once it completes or fails. The webhook payload matches the terminal response of the corresponding GET endpoint.
   */
  #[JsonProperty('webhook')]
  public ?\ElevenLabs\Types\WebhookTarget $webhook;

  /**
   * @var value-of<\ElevenLabs\Types\CreatifyAurora2RequestModelId>
   * The model to use for the generation.
   */
  #[JsonProperty('model_id', required: true)]
  public string $modelId;

  #[JsonProperty('image', required: true)]
  public \ElevenLabs\Types\ImageReference $image;

  #[JsonProperty('audio', required: true)]
  public \ElevenLabs\Types\AudioReference $audio;

  /**
   * @var ?value-of<\ElevenLabs\Types\CreatifyAurora2RequestResolution>
   * The resolution of the output video.
   */
  #[JsonProperty('resolution')]
  public ?string $resolution;

  /**
   * @param array{
   *   modelId: value-of<\ElevenLabs\Types\CreatifyAurora2RequestModelId>,
   *   image: \ElevenLabs\Types\ImageReference,
   *   audio: \ElevenLabs\Types\AudioReference,
   *   webhook?: ?\ElevenLabs\Types\WebhookTarget,
   *   resolution?: ?value-of<\ElevenLabs\Types\CreatifyAurora2RequestResolution>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->webhook = $values['webhook'] ?? null;
    $this->modelId = $values['modelId'];
    $this->image = $values['image'];
    $this->audio = $values['audio'];
    $this->resolution = $values['resolution'] ?? null;

    $this->_dirtyFields = [
      'model_id' => true,
      'image' => true,
      'audio' => true
    ];
    if (array_key_exists('webhook', $values)) {
      $this->_dirtyFields['webhook'] = true;
    }
    if (array_key_exists('resolution', $values)) {
      $this->_dirtyFields['resolution'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->webhook !== null) {
      $parts[] = [
        'name' => 'webhook',
        'contents' => json_encode($this->webhook),
        'headers' => ['Content-Type' => 'application/json']
      ];
    }

    $parts[] = [
      'name' => 'model_id',
      'contents' => $this->modelId
    ];

    $parts[] = [
      'name' => 'image',
      'contents' => json_encode($this->image),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'audio',
      'contents' => json_encode($this->audio),
      'headers' => ['Content-Type' => 'application/json']
    ];

    if ($this->resolution !== null) {
      $parts[] = [
        'name' => 'resolution',
        'contents' => $this->resolution
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
