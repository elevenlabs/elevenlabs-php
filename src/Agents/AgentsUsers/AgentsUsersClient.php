<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\AgentsUsers;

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
class AgentsUsersClient extends BaseService
{
  /** @var array|null Method-level configuration for findByIdentity */
  protected ?array $findByIdentityConfig = null;

  /**
   * Set method-level configuration for findByIdentity.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setFindByIdentityConfig(array $config): static
  {
    $this->findByIdentityConfig = $config;
    return $this;
  }

  /**
   * The end user an active identity belongs to in the caller's workspace, e.g. the `user_id` your conversation initiation data sent for them. Use the returned `user_id` with Erase User Memory or Export User Memory. Never creates a user or identity.
   *
   * @param \ElevenLabs\Agents\AgentsUsers\Requests\FindAgentsUserByIdentityRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\FindAgentsUserByIdentityResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function findByIdentity(
    \ElevenLabs\Agents\AgentsUsers\Requests\FindAgentsUserByIdentityRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\FindAgentsUserByIdentityResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->findByIdentityConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/users/find-by-identity',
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
        \ElevenLabs\Types\FindAgentsUserByIdentityResponseModel::class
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
