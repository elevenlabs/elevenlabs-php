<?php

declare(strict_types=1);

namespace ElevenLabs\Workspace\Groups;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;

use ElevenLabs\Exceptions\HttpValidationErrorException;

use ElevenLabs\Workspace\Groups\Members\MembersClient;

/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class GroupsClient extends BaseService
{
  public MembersClient $members;

  public function __construct(\ElevenLabs\Core\Client\RawClient $client, ?array $options = null)
  {
    parent::__construct($client, $options);
    $this->members = new MembersClient($client, $options);
  }

  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

  /** @var array|null Method-level configuration for search */
  protected ?array $searchConfig = null;

  /** @var array|null Method-level configuration for updateUsageLimit */
  protected ?array $updateUsageLimitConfig = null;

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
   * Set method-level configuration for search.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setSearchConfig(array $config): static
  {
    $this->searchConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for updateUsageLimit.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setUpdateUsageLimitConfig(array $config): static
  {
    $this->updateUsageLimitConfig = $config;
    return $this;
  }

  /**
   * Get all groups in the workspace
   *
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?array<string, \ElevenLabs\Types\WorkspaceGroupResponseModel>
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(?array $options = null): ?array
  {
    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/workspace/groups',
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
      $result = $this->decodeJson($body);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Searches for user groups in the workspace. Multiple or no groups may be returned.
   *
   * @param \ElevenLabs\Workspace\Groups\Requests\SearchGroupsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?array<\ElevenLabs\Types\WorkspaceGroupByNameResponseModel>
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function search(
    \ElevenLabs\Workspace\Groups\Requests\SearchGroupsRequest $request,
    ?array $options = null
  ): ?array {
    $name = $request->name;

    $resolvedConfig = $this->getResolvedConfig($this->searchConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/workspace/groups/search',
      array_merge(
        [
          'query' => [
            'name' => $name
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
        \ElevenLabs\Types\WorkspaceGroupByNameResponseModel::class . '[]'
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
   * Sets the monthly credit usage limit of a billing group, or removes it with `unlimited`. Requires admin access.
   *
   * @param string $groupId The ID of the target group.
   * @param \ElevenLabs\Workspace\Groups\Requests\UpdateWorkspaceGroupUsageLimitRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\UpdateWorkspaceGroupUsageLimitResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function updateUsageLimit(
    string $groupId,
    \ElevenLabs\Workspace\Groups\Requests\UpdateWorkspaceGroupUsageLimitRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\UpdateWorkspaceGroupUsageLimitResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->updateUsageLimitConfig, $options);

    $response = $this->sendRequest(
      'put',
      '/v1/workspace/groups/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($groupId) .
        '/usage-limit',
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
        \ElevenLabs\Types\UpdateWorkspaceGroupUsageLimitResponseModel::class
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
