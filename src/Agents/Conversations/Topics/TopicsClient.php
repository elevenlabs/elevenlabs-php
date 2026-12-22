<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\Conversations\Topics;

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
class TopicsClient extends BaseService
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
   * Returns the latest topic discovery run results for a given agent.
   *
   * @param string $agentId ID of the agent
   * @param \ElevenLabs\Agents\Conversations\Topics\Requests\GetTopicsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\GetAgentTopicsResponseModel
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    string $agentId,
    \ElevenLabs\Agents\Conversations\Topics\Requests\GetTopicsRequest $request = new \ElevenLabs\Agents\Conversations\Topics\Requests\GetTopicsRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\GetAgentTopicsResponseModel {
    $pageSize = $request->pageSize;
    $sortBy = $request->sortBy;
    $sortDirection = $request->sortDirection;
    $fromUnixSecs = $request->fromUnixSecs;
    $toUnixSecs = $request->toUnixSecs;
    $includeEvaluationCriteria = $request->includeEvaluationCriteria;
    $cursor = $request->cursor;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);

    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/convai/agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/topics',
      array_merge(
        [
          'query' => [
            'page_size' => $pageSize,
            'sort_by' => $sortBy,
            'sort_direction' => $sortDirection,
            'from_unix_secs' => $fromUnixSecs,
            'to_unix_secs' => $toUnixSecs,
            'include_evaluation_criteria' => $includeEvaluationCriteria,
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
        \ElevenLabs\Types\GetAgentTopicsResponseModel::class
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
