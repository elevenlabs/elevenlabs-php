<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * Signed, time-limited download URLs for a lipsync job's outputs.
 *
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class LipsyncOutputs extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Signed URL for the lipsynced video, in MP4. The link is valid for at least one hour after it is issued; re-read the job for a fresh one.
   */
  #[JsonProperty('synced_video')]
  public ?string $syncedVideo;

  /**
   * @param array{
   *   syncedVideo?: ?string,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->syncedVideo = $values['syncedVideo'] ?? null;

    if (array_key_exists('syncedVideo', $values)) {
      $this->_dirtyFields['synced_video'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->syncedVideo !== null) {
      $parts[] = [
        'name' => 'synced_video',
        'contents' => $this->syncedVideo
      ];
    }

    return $parts;
  }

  public function validate(): void
  {
  }
}
