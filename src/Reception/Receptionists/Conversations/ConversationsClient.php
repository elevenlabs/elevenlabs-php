<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Receptionists\Conversations;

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
class ConversationsClient extends BaseService
{
  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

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
   * Page through one receptionist's conversations, newest first.
   *
   * @param string $agentId ID of the receptionist. List them with `GET /v1/reception/customer-facing-agents`.
   * @param \ElevenLabs\Reception\Receptionists\Conversations\Requests\ListConversationsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionConversationsPage
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(
    string $agentId,
    \ElevenLabs\Reception\Receptionists\Conversations\Requests\ListConversationsRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionConversationsPage {
    $cursor = $request->cursor;
    $pageSize = $request->pageSize;
    $callStartAfterUnix = $request->callStartAfterUnix;
    $callStartBeforeUnix = $request->callStartBeforeUnix;
    $xiWorkspaceId = $request->xiWorkspaceId;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/customer-facing-agents/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($agentId) .
        '/conversations',
      array_merge(
        [
          'headers' => [
            'xi-workspace-id' => $xiWorkspaceId
          ],
          'query' => [
            'cursor' => $cursor,
            'page_size' => $pageSize,
            'call_start_after_unix' => $callStartAfterUnix,
            'call_start_before_unix' => $callStartBeforeUnix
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
      $result = Serializer::deserialize($body, \ElevenLabs\Types\ReceptionConversationsPage::class);
    } catch (\JsonException | \TypeError | \InvalidArgumentException $e) {
      throw new \ElevenLabs\Exceptions\ElevenlabsException(
        message: "Failed to deserialize the response: {$e->getMessage()}",
        previous: $e
      );
    }
    return $result;
  }
}
