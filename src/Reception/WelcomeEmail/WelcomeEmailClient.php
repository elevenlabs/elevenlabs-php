<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\WelcomeEmail;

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
class WelcomeEmailClient extends BaseService
{
  /** @var array|null Method-level configuration for get */
  protected ?array $getConfig = null;

  /** @var array|null Method-level configuration for update */
  protected ?array $updateConfig = null;

  /** @var array|null Method-level configuration for reset */
  protected ?array $resetConfig = null;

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
   * Set method-level configuration for update.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setUpdateConfig(array $config): static
  {
    $this->updateConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for reset.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setResetConfig(array $config): static
  {
    $this->resetConfig = $config;
    return $this;
  }

  /**
   * The welcome email sent to businesses you create for `language` (the current email language when left out), and whether it is the default
   *
   * @param \ElevenLabs\Reception\WelcomeEmail\Requests\GetWelcomeEmailRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ResellerWelcomeEmailResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    \ElevenLabs\Reception\WelcomeEmail\Requests\GetWelcomeEmailRequest $request = new \ElevenLabs\Reception\WelcomeEmail\Requests\GetWelcomeEmailRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\ResellerWelcomeEmailResponse {
    $language = $request->language;

    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/reseller/welcome-email',
      array_merge(
        [
          'query' => [
            'language' => $language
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
        \ElevenLabs\Types\ResellerWelcomeEmailResponse::class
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
   * Replace the welcome email sent to businesses you create, for `language` (the current email language when left out). Each language keeps its own text.
   *
   * @param \ElevenLabs\Reception\WelcomeEmail\Requests\ResellerWelcomeCopyRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ResellerWelcomeEmailResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function update(
    \ElevenLabs\Reception\WelcomeEmail\Requests\ResellerWelcomeCopyRequest $request = new \ElevenLabs\Reception\WelcomeEmail\Requests\ResellerWelcomeCopyRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\ResellerWelcomeEmailResponse {
    $language = $request->language;

    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->updateConfig, $options);

    $response = $this->sendRequest(
      'put',
      '/v1/reception/reseller/welcome-email',
      array_merge(
        [
          'json' => $request,
          'query' => [
            'language' => $language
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
        \ElevenLabs\Types\ResellerWelcomeEmailResponse::class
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
   * Go back to the default welcome email for `language` (the current email language when left out)
   *
   * @param \ElevenLabs\Reception\WelcomeEmail\Requests\ResetWelcomeEmailRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ResellerWelcomeEmailResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function reset(
    \ElevenLabs\Reception\WelcomeEmail\Requests\ResetWelcomeEmailRequest $request = new \ElevenLabs\Reception\WelcomeEmail\Requests\ResetWelcomeEmailRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\ResellerWelcomeEmailResponse {
    $language = $request->language;

    $resolvedConfig = $this->getResolvedConfig($this->resetConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/reception/reseller/welcome-email/reset',
      array_merge(
        [
          'query' => [
            'language' => $language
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
        \ElevenLabs\Types\ResellerWelcomeEmailResponse::class
      );
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }
}
