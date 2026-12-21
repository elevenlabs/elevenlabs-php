<?php

declare(strict_types=1);

namespace ElevenLabs\Dubbing\Audio;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;

use ElevenLabs\Exceptions\HttpValidationErrorException;

/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class AudioClient extends BaseService
{
  /** @var array|null Method-level configuration for get */
  protected ?array $getConfig = null;

  /**
   * Set method-level configuration for get.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setGetConfig(array $config): static
  {
    $this->getConfig = $config;
    return $this;
  }

  /**
   * Returns dub as a streamed MP3 or MP4 file. If this dub has been edited using Dubbing Studio you need to use the resource render endpoint as this endpoint only returns the original automatic dub result.
   *
   * @param string $dubbingId ID of the dubbing project.
   * @param string $languageCode ID of the language.
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return \Psr\Http\Message\StreamInterface The response body, read as it arrives. getContents() or (string) returns the whole body. Call close() if you stop reading early.
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    string $dubbingId,
    string $languageCode,
    ?array $options = null
  ): \Psr\Http\Message\StreamInterface {
    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendBinaryStreamRequest(
      'get',
      '/v1/dubbing/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($dubbingId) .
        '/audio/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($languageCode),
      array_merge([], ['http_errors' => false]),
      $resolvedConfig
    );

    $body = $response->getBody();

    if ($response->getStatusCode() >= 300) {
      $this->handleErrorResponse($response, $body->getContents(), [
        422 => [
          'modelClass' => \ElevenLabs\Types\HttpValidationError::class,
          'exceptionClass' => HttpValidationErrorException::class
        ]
      ]);
    }

    return $body;
  }
}
