<?php

declare(strict_types=1);

namespace ElevenLabs\Lipsync\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class BodyCreateLipsyncJobV1LipsyncPost extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?\ElevenLabs\Utils\File
   * The video to lipsync, of at most 3 GiB and 60 minutes. Provide this or `video_url`, not both.
   */
  #[JsonProperty('video_file')]
  public ?\ElevenLabs\Utils\File $videoFile;

  /**
   * Public HTTP(S) URL the video is fetched from server-side, subject to the same limits as `video_file`. Provide this or `video_file`, not both.
   */
  #[JsonProperty('video_url')]
  public ?string $videoUrl;

  /**
   * @var ?\ElevenLabs\Utils\File
   * Optional audio to lipsync the video to, replacing its own audio track: an audio file, or a video file whose audio track is used, of at most 3 GiB. It must not be longer than the video. Provide at most one of this or `audio_url`.
   */
  #[JsonProperty('audio_file')]
  public ?\ElevenLabs\Utils\File $audioFile;

  /**
   * Public HTTP(S) URL of optional audio to lipsync the video to, fetched server-side, subject to the same limits as `audio_file`. Provide at most one of this or `audio_file`.
   */
  #[JsonProperty('audio_url')]
  public ?string $audioUrl;

  /**
   * @var ?value-of<\ElevenLabs\Lipsync\Types\CreateLipsyncRequestModelId>
   * Identifier of the lipsync model to use.
   */
  #[JsonProperty('model_id')]
  public ?string $modelId;

  /**
   * Optional free-form string (at most 500 characters) to identify the job on your end. Stored and echoed back verbatim; it does not affect the lipsync.
   */
  #[JsonProperty('reference')]
  public ?string $reference;

  /**
   * @param array{
   *   videoFile?: ?\ElevenLabs\Utils\File,
   *   videoUrl?: ?string,
   *   audioFile?: ?\ElevenLabs\Utils\File,
   *   audioUrl?: ?string,
   *   modelId?: ?value-of<\ElevenLabs\Lipsync\Types\CreateLipsyncRequestModelId>,
   *   reference?: ?string,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->videoFile = $values['videoFile'] ?? null;
    $this->videoUrl = $values['videoUrl'] ?? null;
    $this->audioFile = $values['audioFile'] ?? null;
    $this->audioUrl = $values['audioUrl'] ?? null;
    $this->modelId = $values['modelId'] ?? 'eleven_lipsync_v1';
    $this->reference = $values['reference'] ?? null;

    if (array_key_exists('videoFile', $values)) {
      $this->_dirtyFields['video_file'] = true;
    }
    if (array_key_exists('videoUrl', $values)) {
      $this->_dirtyFields['video_url'] = true;
    }
    if (array_key_exists('audioFile', $values)) {
      $this->_dirtyFields['audio_file'] = true;
    }
    if (array_key_exists('audioUrl', $values)) {
      $this->_dirtyFields['audio_url'] = true;
    }
    if (array_key_exists('modelId', $values)) {
      $this->_dirtyFields['model_id'] = true;
    }
    if (array_key_exists('reference', $values)) {
      $this->_dirtyFields['reference'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->videoFile !== null) {
      $parts[] = $this->videoFile->toMultipartFormDataPart('video_file')->toGuzzlePart();
    }

    if ($this->videoUrl !== null) {
      $parts[] = [
        'name' => 'video_url',
        'contents' => $this->videoUrl
      ];
    }

    if ($this->audioFile !== null) {
      $parts[] = $this->audioFile->toMultipartFormDataPart('audio_file')->toGuzzlePart();
    }

    if ($this->audioUrl !== null) {
      $parts[] = [
        'name' => 'audio_url',
        'contents' => $this->audioUrl
      ];
    }

    if ($this->modelId !== null) {
      $parts[] = [
        'name' => 'model_id',
        'contents' => $this->modelId
      ];
    }

    if ($this->reference !== null) {
      $parts[] = [
        'name' => 'reference',
        'contents' => $this->reference
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
