<?php

declare(strict_types=1);

namespace ElevenLabs\Flows\Image;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;
use ElevenLabs\Utils\Validator;

use ElevenLabs\Exceptions\HttpValidationErrorException;

/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class ImageClient extends BaseService
{
  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

  /** @var array|null Method-level configuration for create */
  protected ?array $createConfig = null;

  /** @var array|null Method-level configuration for get */
  protected ?array $getConfig = null;

  /**
   * Set method-level configuration for list.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setListConfig(array $config): static
  {
    $this->listConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for create.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setCreateConfig(array $config): static
  {
    $this->createConfig = $config;
    return $this;
  }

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
   * List the image generations created through this API, newest first.
   *
   * @param \ElevenLabs\Flows\Image\Requests\ListImageRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\MediaGenerationListResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(
    \ElevenLabs\Flows\Image\Requests\ListImageRequest $request = new \ElevenLabs\Flows\Image\Requests\ListImageRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\MediaGenerationListResponse {
    $cursor = $request->cursor;
    $pageSize = $request->pageSize;
    $status = $request->status;
    $modelId = $request->modelId;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/flows/image',
      array_merge(
        [
          'query' => [
            'cursor' => $cursor,
            'page_size' => $pageSize,
            'status' => $status,
            'model_id' => $modelId
          ]
        ],
        ['http_errors' => false]
      ),
      $resolvedConfig
    );

    $body = $response->getBody()->getContents();

    $this->handleErrorResponse($response, $body, [
      422 => [
        'modelClass' => \ElevenLabs\Types\HttpValidationError::class,
        'exceptionClass' => HttpValidationErrorException::class
      ]
    ]);

    try {
      $result = Serializer::deserialize(
        $body,
        \ElevenLabs\Types\MediaGenerationListResponse::class
      );
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Start an image generation with the selected model.
   *
   * @param \ElevenLabs\Types\GptImage1Request|\ElevenLabs\Types\GptImage15Request|\ElevenLabs\Types\GptImage2Request|\ElevenLabs\Types\GptImage25SunburstRequest|\ElevenLabs\Types\GptImage25FlareRequest|\ElevenLabs\Types\GptImage26SunburstRequest|\ElevenLabs\Types\GptImage26FlareRequest|\ElevenLabs\Types\Gemini25FlashImageRequest|\ElevenLabs\Types\Gemini3ProImageRequest|\ElevenLabs\Types\Gemini31FlashImageRequest|\ElevenLabs\Types\Gemini31FlashLiteImageRequest|\ElevenLabs\Types\BytedanceSeedream5LiteRequest|\ElevenLabs\Types\BytedanceSeedream5ProRequest $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\MediaGenerationCreateResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function create(
    \ElevenLabs\Types\GptImage1Request|\ElevenLabs\Types\GptImage15Request|\ElevenLabs\Types\GptImage2Request|\ElevenLabs\Types\GptImage25SunburstRequest|\ElevenLabs\Types\GptImage25FlareRequest|\ElevenLabs\Types\GptImage26SunburstRequest|\ElevenLabs\Types\GptImage26FlareRequest|\ElevenLabs\Types\Gemini25FlashImageRequest|\ElevenLabs\Types\Gemini3ProImageRequest|\ElevenLabs\Types\Gemini31FlashImageRequest|\ElevenLabs\Types\Gemini31FlashLiteImageRequest|\ElevenLabs\Types\BytedanceSeedream5LiteRequest|\ElevenLabs\Types\BytedanceSeedream5ProRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\MediaGenerationCreateResponse {
    $resolvedConfig = $this->getResolvedConfig($this->createConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/flows/image',
      array_merge(['json' => $request], ['http_errors' => false]),
      $resolvedConfig
    );

    $body = $response->getBody()->getContents();

    $this->handleErrorResponse($response, $body, [
      422 => [
        'modelClass' => \ElevenLabs\Types\HttpValidationError::class,
        'exceptionClass' => HttpValidationErrorException::class
      ]
    ]);

    try {
      $result = Serializer::deserialize(
        $body,
        \ElevenLabs\Types\MediaGenerationCreateResponse::class
      );
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Retrieve the status of an image generation, and retrieve its output URL once completed.
   *
   * @param string $generationId
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\MediaGenerationResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    string $generationId,
    ?array $options = null
  ): ?\ElevenLabs\Types\MediaGenerationResponse {
    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/flows/image/' . \ElevenLabs\Core\Client\RawClient::encodePathParam($generationId),
      array_merge([], ['http_errors' => false]),
      $resolvedConfig
    );

    $body = $response->getBody()->getContents();

    $this->handleErrorResponse($response, $body, [
      422 => [
        'modelClass' => \ElevenLabs\Types\HttpValidationError::class,
        'exceptionClass' => HttpValidationErrorException::class
      ]
    ]);

    try {
      $result = \ElevenLabs\Types\MediaGenerationResponse::fromArray($this->decodeJson($body));
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }
}
