<?php

declare(strict_types=1);

namespace ElevenLabs\User\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class GetUserRequest extends JsonSerializableType
{
  /**
   * @var ?bool $includePicture Whether to include `picture`, the photo from the user's sign-in provider.
   */
  public ?bool $includePicture;

  /**
   * @param array{
   *   includePicture?: ?bool,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->includePicture = $values['includePicture'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'includePicture' => $data['include_picture'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->includePicture !== null) {
      $result['include_picture'] = $this->includePicture;
    }
    return $result;
  }
}
