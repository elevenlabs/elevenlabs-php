<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\TriageTickets;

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
class TriageTicketsClient extends BaseService
{
  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

  /** @var array|null Method-level configuration for createManual */
  protected ?array $createManualConfig = null;

  /** @var array|null Method-level configuration for listForWorkspace */
  protected ?array $listForWorkspaceConfig = null;

  /** @var array|null Method-level configuration for create */
  protected ?array $createConfig = null;

  /** @var array|null Method-level configuration for listAssignableUsers */
  protected ?array $listAssignableUsersConfig = null;

  /** @var array|null Method-level configuration for get */
  protected ?array $getConfig = null;

  /** @var array|null Method-level configuration for update */
  protected ?array $updateConfig = null;

  /** @var array|null Method-level configuration for delete */
  protected ?array $deleteConfig = null;

  /** @var array|null Method-level configuration for addComment */
  protected ?array $addCommentConfig = null;

  /** @var array|null Method-level configuration for merge */
  protected ?array $mergeConfig = null;

  /** @var array|null Method-level configuration for addTurnComment */
  protected ?array $addTurnCommentConfig = null;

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
   * Set method-level configuration for createManual.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setCreateManualConfig(array $config): static
  {
    $this->createManualConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for listForWorkspace.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setListForWorkspaceConfig(array $config): static
  {
    $this->listForWorkspaceConfig = $config;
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
   * Set method-level configuration for listAssignableUsers.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setListAssignableUsersConfig(array $config): static
  {
    $this->listAssignableUsersConfig = $config;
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
   * Set method-level configuration for addComment.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setAddCommentConfig(array $config): static
  {
    $this->addCommentConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for merge.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setMergeConfig(array $config): static
  {
    $this->mergeConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for addTurnComment.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setAddTurnCommentConfig(array $config): static
  {
    $this->addTurnCommentConfig = $config;
    return $this;
  }

  /**
   * List an agent's issues, ordered by most recently created first unless sorted by priority. These are issues about the agent's own performance on a conversation (to work on with Architect), not issues an agent opens for end users.
   *
   * @param string $agentId
   * @param \ElevenLabs\Agents\TriageTickets\Requests\ListTriageTicketsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\GetAgentIssuesPageResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(
    string $agentId,
    \ElevenLabs\Agents\TriageTickets\Requests\ListTriageTicketsRequest $request = new \ElevenLabs\Agents\TriageTickets\Requests\ListTriageTicketsRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\GetAgentIssuesPageResponseModel {
    $pageSize = $request->pageSize;
    $conversationId = $request->conversationId;
    $status = $request->status;
    $sources = $request->sources;
    $priorities = $request->priorities;
    $sortBy = $request->sortBy;
    $ownerUserId = $request->ownerUserId;
    $assigneeUserId = $request->assigneeUserId;
    $label = $request->label;
    $mergedIntoIssueId = $request->mergedIntoIssueId;
    $mergedIntoTicketId = $request->mergedIntoTicketId;
    $search = $request->search;
    $cursor = $request->cursor;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);
    Validator::validateString($search, 'search', maxLength: 200);

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/convai/agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/triage-tickets',
      array_merge(
        [
          'query' => [
            'page_size' => $pageSize,
            'conversation_id' => $conversationId,
            'status' => $status,
            'sources' => $sources,
            'priorities' => $priorities,
            'sort_by' => $sortBy,
            'owner_user_id' => $ownerUserId,
            'assignee_user_id' => $assigneeUserId,
            'label' => $label,
            'merged_into_issue_id' => $mergedIntoIssueId,
            'merged_into_ticket_id' => $mergedIntoTicketId,
            'search' => $search,
            'cursor' => $cursor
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
        \ElevenLabs\Types\GetAgentIssuesPageResponseModel::class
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
   * Manually raise a follow-up issue against an agent, not tied to any conversation (for example a task like 'add the KB about X'). Without a title, one is derived from the comment. Requires viewer access to the agent.
   *
   * @param string $agentId
   * @param \ElevenLabs\Types\CreateManualIssueRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\AgentIssueResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function createManual(
    string $agentId,
    \ElevenLabs\Types\CreateManualIssueRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\AgentIssueResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->createManualConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/triage-tickets',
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\AgentIssueResponseModel::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * List agent issues across every agent in the workspace, ordered by most recently created first. Use this to build a workspace-wide view (for example, issues assigned to the caller). Supports the same filters, sorting and search as the per-agent endpoint. Issues for agents the caller cannot access are omitted.
   *
   * @param \ElevenLabs\Agents\TriageTickets\Requests\ListForWorkspaceTriageTicketsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\GetAgentIssuesPageResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function listForWorkspace(
    \ElevenLabs\Agents\TriageTickets\Requests\ListForWorkspaceTriageTicketsRequest $request = new \ElevenLabs\Agents\TriageTickets\Requests\ListForWorkspaceTriageTicketsRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\GetAgentIssuesPageResponseModel {
    $pageSize = $request->pageSize;
    $agentId = $request->agentId;
    $conversationId = $request->conversationId;
    $status = $request->status;
    $sources = $request->sources;
    $priorities = $request->priorities;
    $sortBy = $request->sortBy;
    $ownerUserId = $request->ownerUserId;
    $assigneeUserId = $request->assigneeUserId;
    $label = $request->label;
    $mergedIntoIssueId = $request->mergedIntoIssueId;
    $mergedIntoTicketId = $request->mergedIntoTicketId;
    $search = $request->search;
    $cursor = $request->cursor;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);
    Validator::validateString($search, 'search', maxLength: 200);

    $resolvedConfig = $this->getResolvedConfig($this->listForWorkspaceConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/convai/triage-tickets',
      array_merge(
        [
          'query' => [
            'page_size' => $pageSize,
            'agent_id' => $agentId,
            'conversation_id' => $conversationId,
            'status' => $status,
            'sources' => $sources,
            'priorities' => $priorities,
            'sort_by' => $sortBy,
            'owner_user_id' => $ownerUserId,
            'assignee_user_id' => $assigneeUserId,
            'label' => $label,
            'merged_into_issue_id' => $mergedIntoIssueId,
            'merged_into_ticket_id' => $mergedIntoTicketId,
            'search' => $search,
            'cursor' => $cursor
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
        \ElevenLabs\Types\GetAgentIssuesPageResponseModel::class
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
   * Raise an issue about an agent's performance on a conversation, to work on with Architect. Provide an overall comment and/or turn-level comments describing what went wrong.
   *
   * @param \ElevenLabs\Types\CreateAgentIssueRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\AgentIssueResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function create(
    \ElevenLabs\Types\CreateAgentIssueRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\AgentIssueResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->createConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/triage-tickets',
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\AgentIssueResponseModel::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * All non-service-account workspace members, each flagged with whether they currently have at least viewer access to the agent. Members without access are included (not filtered out) so the UI can offer them as an assignee and prompt to grant access first.
   *
   * @param string $agentId
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?array<\ElevenLabs\Types\AssignableUserResponseModel>
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function listAssignableUsers(string $agentId, ?array $options = null): ?array
  {
    $resolvedConfig = $this->getResolvedConfig($this->listAssignableUsersConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/convai/agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/triage-tickets/assignable-users',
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
        \ElevenLabs\Types\AssignableUserResponseModel::class . '[]'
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
   * Get an agent issue by ID.
   *
   * @param string $agentqaTicketId
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\AgentIssueResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    string $agentqaTicketId,
    ?array $options = null
  ): ?\ElevenLabs\Types\AgentIssueResponseModel {
    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/convai/triage-tickets/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentqaTicketId),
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\AgentIssueResponseModel::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Update an agent issue's title, comment, status, priority, labels, and/or assignee. Requires viewer access to the issue's agent.
   *
   * @param string $agentqaTicketId
   * @param \ElevenLabs\Types\PatchAgentIssueRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\AgentIssueResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function update(
    string $agentqaTicketId,
    \ElevenLabs\Types\PatchAgentIssueRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\AgentIssueResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->updateConfig, $options);

    $response = $this->sendRequest(
      'patch',
      '/v1/convai/triage-tickets/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentqaTicketId),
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\AgentIssueResponseModel::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Delete an agent issue. Restricted to the issue creator or a workspace admin.
   *
   * @param string $agentqaTicketId
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return void
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function delete(string $agentqaTicketId, ?array $options = null): void
  {
    $resolvedConfig = $this->getResolvedConfig($this->deleteConfig, $options);

    $response = $this->sendRequest(
      'delete',
      '/v1/convai/triage-tickets/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentqaTicketId),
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
  }

  /**
   * Append a comment discussing how to resolve the agent issue. Requires viewer access to the issue's agent.
   *
   * @param string $agentqaTicketId
   * @param \ElevenLabs\Types\AddIssueCommentRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\AgentIssueResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function addComment(
    string $agentqaTicketId,
    \ElevenLabs\Types\AddIssueCommentRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\AgentIssueResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->addCommentConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/triage-tickets/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentqaTicketId) .
        '/comments',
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\AgentIssueResponseModel::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Merge other open issues of the same agent into this pending, in-progress, or resolved one. Their conversations move onto this issue, its priority is raised to the highest among them, and they are kept with status 'merged'. Requires viewer access to the issue's agent.
   *
   * @param string $agentqaTicketId
   * @param \ElevenLabs\Types\MergeAgentIssuesRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\AgentIssueResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function merge(
    string $agentqaTicketId,
    \ElevenLabs\Types\MergeAgentIssuesRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\AgentIssueResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->mergeConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/triage-tickets/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentqaTicketId) .
        '/merge',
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\AgentIssueResponseModel::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Append a turn-level comment to an agent issue. Requires viewer access to the issue's agent.
   *
   * @param string $agentqaTicketId
   * @param \ElevenLabs\Types\AddTurnCommentRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\AgentIssueResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function addTurnComment(
    string $agentqaTicketId,
    \ElevenLabs\Types\AddTurnCommentRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\AgentIssueResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->addTurnCommentConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/triage-tickets/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentqaTicketId) .
        '/turn-comments',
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\AgentIssueResponseModel::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }
}
