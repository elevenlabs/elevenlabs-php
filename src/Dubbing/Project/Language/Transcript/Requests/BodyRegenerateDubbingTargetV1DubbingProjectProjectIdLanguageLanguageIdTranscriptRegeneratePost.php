<?php

declare(strict_types=1);

namespace ElevenLabs\Dubbing\Project\Language\Transcript\Requests;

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
class BodyRegenerateDubbingTargetV1DubbingProjectProjectIdLanguageLanguageIdTranscriptRegeneratePost
  extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var string[]|null
   * Segments to re-dub even though they have not been edited, for a fresh take. Billed like edited segments. Edited segments are re-dubbed either way.
   */
  #[JsonProperty('segment_ids'), ArrayType(['string'])]
  public ?array $segmentIds;

  /**
   * @param array{
   *   segmentIds?: string[]|null,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->segmentIds = $values['segmentIds'] ?? null;

    if (array_key_exists('segmentIds', $values)) {
      $this->_dirtyFields['segment_ids'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->segmentIds !== null) {
      foreach ($this->segmentIds ?? [] as $item) {
        $parts[] = [
          'name' => 'segment_ids',
          'contents' => $item
        ];
      }
    }

    return $parts;
  }

  public function validate(): void
  {
    Validator::validateArray($this->segmentIds, 'segment_ids', maxItems: 500);
  }
}
