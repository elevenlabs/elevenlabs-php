<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;
use ElevenLabs\Utils\Validator;

use ElevenLabs\Exceptions\HttpValidationErrorException;

use ElevenLabs\Reception\Workspaces\Usage\UsageClient;
use ElevenLabs\Reception\Workspaces\BillingPeriods\BillingPeriodsClient;
use ElevenLabs\Reception\Workspaces\Team\TeamClient;

/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class WorkspacesClient extends BaseService
{
  public UsageClient $usage;
  public BillingPeriodsClient $billingPeriods;
  public TeamClient $team;

  public function __construct(\ElevenLabs\Core\Client\RawClient $client, ?array $options = null)
  {
    parent::__construct($client, $options);
    $this->usage = new UsageClient($client, $options);
    $this->billingPeriods = new BillingPeriodsClient($client, $options);
    $this->team = new TeamClient($client, $options);
  }

  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

  /** @var array|null Method-level configuration for create */
  protected ?array $createConfig = null;

  /** @var array|null Method-level configuration for update */
  protected ?array $updateConfig = null;

  /** @var array|null Method-level configuration for delete */
  protected ?array $deleteConfig = null;

  /** @var array|null Method-level configuration for completeOnboarding */
  protected ?array $completeOnboardingConfig = null;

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
   * Set method-level configuration for delete.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setDeleteConfig(array $config): static
  {
    $this->deleteConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for completeOnboarding.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setCompleteOnboardingConfig(array $config): static
  {
    $this->completeOnboardingConfig = $config;
    return $this;
  }

  /**
   * List workspaces attributed to the caller's reseller, with cursor-based pagination
   *
   * @param \ElevenLabs\Reception\Workspaces\Requests\ListWorkspacesRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ResellerWorkspacesResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(
    \ElevenLabs\Reception\Workspaces\Requests\ListWorkspacesRequest $request = new \ElevenLabs\Reception\Workspaces\Requests\ListWorkspacesRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\ResellerWorkspacesResponse {
    $cursor = $request->cursor;
    $pageSize = $request->pageSize;
    $search = $request->search;
    $sort = $request->sort;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);
    Validator::validateString($search, 'search', maxLength: 100);

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/reseller/workspaces',
      array_merge(
        [
          'query' => [
            'cursor' => $cursor,
            'page_size' => $pageSize,
            'search' => $search,
            'sort' => $sort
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\ResellerWorkspacesResponse::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Create a workspace for one of your customers, optionally with a tier, a phone number and team invites.
   *
   * @param \ElevenLabs\Reception\Workspaces\Requests\ReceptionProvisionResellerWorkspaceRequest $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ProvisionResellerWorkspaceResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function create(
    \ElevenLabs\Reception\Workspaces\Requests\ReceptionProvisionResellerWorkspaceRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ProvisionResellerWorkspaceResponse {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->createConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/reception/reseller/workspaces',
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
        \ElevenLabs\Types\ProvisionResellerWorkspaceResponse::class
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
   * Update a customer workspace. Only the fields sent are changed.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param \ElevenLabs\Reception\Workspaces\Requests\UpdateResellerWorkspaceRequest $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ResellerWorkspaceSummary
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function update(
    string $workspaceId,
    \ElevenLabs\Reception\Workspaces\Requests\UpdateResellerWorkspaceRequest $request = new \ElevenLabs\Reception\Workspaces\Requests\UpdateResellerWorkspaceRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\ResellerWorkspaceSummary {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->updateConfig, $options);

    $response = $this->sendRequest(
      'patch',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId),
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\ResellerWorkspaceSummary::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Delete the workspace's Reception data, unassign its phone numbers, remove it from the reseller's workspace list, and block its members from Reception. Keeps its workspace identity records. Standard billing requires the workspace's subscription to end first.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ResellerWorkspaceSoftDeleteResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function delete(
    string $workspaceId,
    ?array $options = null
  ): ?\ElevenLabs\Types\ResellerWorkspaceSoftDeleteResponse {
    $resolvedConfig = $this->getResolvedConfig($this->deleteConfig, $options);

    $response = $this->sendRequest(
      'delete',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId),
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
      $result = Serializer::deserialize(
        $body,
        \ElevenLabs\Types\ResellerWorkspaceSoftDeleteResponse::class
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
   * Finish setting up the workspace: create its receptionist and assistant from the business profile, reusing a receptionist from a setup already started, and connect your phone number, if you supply one. Safe to retry.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ResellerWorkspaceOnboardingResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function completeOnboarding(
    string $workspaceId,
    ?array $options = null
  ): ?\ElevenLabs\Types\ResellerWorkspaceOnboardingResponse {
    $resolvedConfig = $this->getResolvedConfig($this->completeOnboardingConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId) .
        '/complete-onboarding',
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
      $result = Serializer::deserialize(
        $body,
        \ElevenLabs\Types\ResellerWorkspaceOnboardingResponse::class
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
