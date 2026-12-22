<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\UserMemory\Facts;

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
class FactsClient extends BaseService
{
  /** @var array|null Method-level configuration for delete */
  protected ?array $deleteConfig = null;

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
   * Delete one thing this agent remembers about an end user, e.g. because it is wrong. Earlier and later values of the same fact are kept and listed separately in Export User Memory. The agent still reads the user's recent conversations verbatim, so it can come across it there until those conversations are erased with Erase User Memory or deleted with Delete Conversation.
   *
   * @param string $agentId The id of an agent.
   * @param string $factId ID of the fact, as listed by Export User Memory.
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
  public function delete(string $agentId, string $factId, ?array $options = null): void
  {
    $resolvedConfig = $this->getResolvedConfig($this->deleteConfig, $options);

    $response = $this->sendRequest(
      'delete',
      '/v1/convai/agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/user-memory/facts/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($factId),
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
}
