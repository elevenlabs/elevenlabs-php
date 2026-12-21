<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Receptionists\Procedures;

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
class ProceduresClient extends BaseService
{
  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

  /** @var array|null Method-level configuration for create */
  protected ?array $createConfig = null;

  /** @var array|null Method-level configuration for update */
  protected ?array $updateConfig = null;

  /** @var array|null Method-level configuration for delete */
  protected ?array $deleteConfig = null;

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
   * List the procedures (SOPs) on the named receptionist, with the tools each one is missing.
   *
   * @param string $agentId ID of the receptionist. List them with `GET /v1/reception/customer-facing-agents`.
   * @param \ElevenLabs\Reception\Receptionists\Procedures\Requests\ListProceduresRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?array<\ElevenLabs\Types\ReceptionProcedureResponse>
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(
    string $agentId,
    \ElevenLabs\Reception\Receptionists\Procedures\Requests\ListProceduresRequest $request,
    ?array $options = null
  ): ?array {
    $xiWorkspaceId = $request->xiWorkspaceId;

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/customer-facing-agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/procedures',
      array_merge(
        [
          'headers' => [
            'xi-workspace-id' => $xiWorkspaceId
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
        \ElevenLabs\Types\ReceptionProcedureResponse::class . '[]'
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
   * Add a procedure (SOP) to the named receptionist.
   *
   * @param string $agentId ID of the receptionist. List them with `GET /v1/reception/customer-facing-agents`.
   * @param \ElevenLabs\Reception\Receptionists\Procedures\Requests\ReceptionCreateProcedureRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionProcedure
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function create(
    string $agentId,
    \ElevenLabs\Reception\Receptionists\Procedures\Requests\ReceptionCreateProcedureRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionProcedure {
    $xiWorkspaceId = $request->xiWorkspaceId;

    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->createConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/reception/customer-facing-agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/procedures',
      array_merge(
        [
          'json' => $request,
          'headers' => [
            'xi-workspace-id' => $xiWorkspaceId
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\ReceptionProcedure::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Replace an existing procedure on the named receptionist. Send every field: an omitted `body` resets to empty.
   *
   * @param string $agentId ID of the receptionist. List them with `GET /v1/reception/customer-facing-agents`.
   * @param string $procedureId ID of the procedure. Returned when you add one; list them with `GET /v1/reception/customer-facing-agents/{agent_id}/procedures`.
   * @param \ElevenLabs\Reception\Receptionists\Procedures\Requests\ReceptionUpdateProcedureRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionProcedure
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function update(
    string $agentId,
    string $procedureId,
    \ElevenLabs\Reception\Receptionists\Procedures\Requests\ReceptionUpdateProcedureRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionProcedure {
    $xiWorkspaceId = $request->xiWorkspaceId;

    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->updateConfig, $options);

    $response = $this->sendRequest(
      'put',
      '/v1/reception/customer-facing-agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/procedures/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($procedureId),
      array_merge(
        [
          'json' => $request,
          'headers' => [
            'xi-workspace-id' => $xiWorkspaceId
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\ReceptionProcedure::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }

  /**
   * Delete a procedure from the named receptionist.
   *
   * @param string $agentId ID of the receptionist. List them with `GET /v1/reception/customer-facing-agents`.
   * @param string $procedureId ID of the procedure. Returned when you add one; list them with `GET /v1/reception/customer-facing-agents/{agent_id}/procedures`.
   * @param \ElevenLabs\Reception\Receptionists\Procedures\Requests\DeleteProceduresRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?array<string, string>
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function delete(
    string $agentId,
    string $procedureId,
    \ElevenLabs\Reception\Receptionists\Procedures\Requests\DeleteProceduresRequest $request,
    ?array $options = null
  ): ?array {
    $xiWorkspaceId = $request->xiWorkspaceId;

    $resolvedConfig = $this->getResolvedConfig($this->deleteConfig, $options);

    $response = $this->sendRequest(
      'delete',
      '/v1/reception/customer-facing-agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/procedures/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($procedureId),
      array_merge(
        [
          'headers' => [
            'xi-workspace-id' => $xiWorkspaceId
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
      $result = $this->decodeJson($body);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }
}
