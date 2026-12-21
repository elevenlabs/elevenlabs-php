<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\UserMemory;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;

use ElevenLabs\Exceptions\HttpValidationErrorException;

use ElevenLabs\Agents\UserMemory\Facts\FactsClient;
use ElevenLabs\Agents\UserMemory\Entities\EntitiesClient;

/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class UserMemoryClient extends BaseService
{
  public FactsClient $facts;
  public EntitiesClient $entities;

  public function __construct(\ElevenLabs\Core\Client\RawClient $client, ?array $options = null)
  {
    parent::__construct($client, $options);
    $this->facts = new FactsClient($client, $options);
    $this->entities = new EntitiesClient($client, $options);
  }

  /** @var array|null Method-level configuration for erase */
  protected ?array $eraseConfig = null;

  /** @var array|null Method-level configuration for export */
  protected ?array $exportConfig = null;

  /**
   * Set method-level configuration for erase.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setEraseConfig(array $config): static
  {
    $this->eraseConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for export.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setExportConfig(array $config): static
  {
    $this->exportConfig = $config;
    return $this;
  }

  /**
   * Erase what this agent remembers about an end user: it stops drawing on their earlier conversations, and what it learned from them is deleted. With `opt_out`, it also stops remembering them in future ones. Other agents' memories of the user are kept. The conversations themselves are not deleted; use the Delete Conversation endpoint for that.
   *
   * @param string $agentId The id of an agent.
   * @param \ElevenLabs\Agents\UserMemory\Requests\EraseUserMemoryRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\EraseUserMemoryResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function erase(
    string $agentId,
    \ElevenLabs\Agents\UserMemory\Requests\EraseUserMemoryRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\EraseUserMemoryResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->eraseConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/user-memory/erase',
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
        \ElevenLabs\Types\EraseUserMemoryResponseModel::class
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
   * Get a copy of everything this agent remembers about an end user, to answer their request to access or take their data; each agent remembers its users separately. Conversations are not included; use the Get Conversation Details endpoint for those. Someone who reached you under identities that were never linked is a separate user for each.
   *
   * @param string $agentId The id of an agent.
   * @param \ElevenLabs\Agents\UserMemory\Requests\ExportUserMemoryRequestModel $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ExportUserMemoryResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function export(
    string $agentId,
    \ElevenLabs\Agents\UserMemory\Requests\ExportUserMemoryRequestModel $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ExportUserMemoryResponseModel {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->exportConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/convai/agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/user-memory/export',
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
        \ElevenLabs\Types\ExportUserMemoryResponseModel::class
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
