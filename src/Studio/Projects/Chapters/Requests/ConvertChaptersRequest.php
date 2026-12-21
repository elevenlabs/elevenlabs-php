<?php

declare(strict_types=1);

namespace ElevenLabs\Studio\Projects\Chapters\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class ConvertChaptersRequest extends JsonSerializableType
{
  /**
   * @var ?bool $regenerateOutdated Whether to also regenerate the converted paragraphs whose audio no longer matches the current settings.
   */
  public ?bool $regenerateOutdated;

  /**
   * @param array{
   *   regenerateOutdated?: ?bool,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->regenerateOutdated = $values['regenerateOutdated'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'regenerateOutdated' => $data['regenerate_outdated'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->regenerateOutdated !== null) {
      $result['regenerate_outdated'] = $this->regenerateOutdated;
    }
    return $result;
  }
}
