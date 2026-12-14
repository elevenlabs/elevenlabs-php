<?php

declare(strict_types=1);

namespace ElevenLabs\SpeechEngine\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;

class SpeechEngineUpstreamRequest extends JsonSerializableType
{
  /**
   * @var ?string $elevenLabsSpeechEngineSignature
   */
  public ?string $elevenLabsSpeechEngineSignature;

  /**
   * @var ?string $elevenLabsSpeechEngineAuthorization
   */
  public ?string $elevenLabsSpeechEngineAuthorization;

  /**
   * @param array{
   *   elevenLabsSpeechEngineSignature?: ?string,
   *   elevenLabsSpeechEngineAuthorization?: ?string,
   * } $values
   */
  public function __construct(array $values = [])
  {
    $this->elevenLabsSpeechEngineSignature = $values['elevenLabsSpeechEngineSignature'] ?? null;
    $this->elevenLabsSpeechEngineAuthorization =
      $values['elevenLabsSpeechEngineAuthorization'] ?? null;
  }

  /**
   * @param array<string, mixed> $data
   * @return self
   */
  public static function fromArray(array $data): self
  {
    return new self([
      'elevenLabsSpeechEngineSignature' => $data['X-ElevenLabs-Speech-Engine-Signature'] ?? null,
      'elevenLabsSpeechEngineAuthorization' =>
        $data['X-ElevenLabs-Speech-Engine-Authorization'] ?? null
    ]);
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    $result = [];
    if ($this->elevenLabsSpeechEngineSignature !== null) {
      $result['X-ElevenLabs-Speech-Engine-Signature'] = $this->elevenLabsSpeechEngineSignature;
    }
    if ($this->elevenLabsSpeechEngineAuthorization !== null) {
      $result['X-ElevenLabs-Speech-Engine-Authorization'] =
        $this->elevenLabsSpeechEngineAuthorization;
    }
    return $result;
  }
}
