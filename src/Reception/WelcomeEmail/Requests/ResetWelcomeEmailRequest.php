<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\WelcomeEmail\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Reception\WelcomeEmail\Types\ResetWelcomeEmailRequestLanguage;

class ResetWelcomeEmailRequest extends JsonSerializableType
{
  /**
   * @var ?value-of<ResetWelcomeEmailRequestLanguage> $language
   */
  public ?string $language;

  /**
   * @param array{
   *   language?: ?value-of<ResetWelcomeEmailRequestLanguage>,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->language = $values['language'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'language' => $data['language'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->language !== null) {
      $result['language'] = $this->language;
    }
    return $result;
  }
}
