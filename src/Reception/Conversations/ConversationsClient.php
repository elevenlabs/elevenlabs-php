<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Conversations;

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

  /** @var array|null Method-level configuration for get */
  protected ?array $getConfig = null;

  /** @var array|null Method-level configuration for getRecording */
  protected ?array $getRecordingConfig = null;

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
   * Set method-level configuration for getRecording.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setGetRecordingConfig(array $config): static
  {
    $this->getRecordingConfig = $config;
    return $this;
  }

  /**
   * Page through the workspace's receptionist conversations, newest first.
   *
   * @param \ElevenLabs\Reception\Conversations\Requests\ListConversationsRequest $request Request parameters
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
    \ElevenLabs\Reception\Conversations\Requests\ListConversationsRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionConversationsPage {
    $agentId = $request->agentId;
    $cursor = $request->cursor;
    $pageSize = $request->pageSize;
    $callStartAfterUnix = $request->callStartAfterUnix;
    $callStartBeforeUnix = $request->callStartBeforeUnix;
    $xiWorkspaceId = $request->xiWorkspaceId;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/conversations',
      array_merge(
        [
          'headers' => [
            'xi-workspace-id' => $xiWorkspaceId
          ],
          'query' => [
            'agent_id' => $agentId,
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

  /**
   * Read one conversation with its transcript, and the messages and knowledge gaps it left.
   *
   * @param string $conversationId ID of the conversation.
   * @param \ElevenLabs\Reception\Conversations\Requests\GetConversationsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionConversationDetail
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    string $conversationId,
    \ElevenLabs\Reception\Conversations\Requests\GetConversationsRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionConversationDetail {
    $xiWorkspaceId = $request->xiWorkspaceId;

    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/conversations/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($conversationId),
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
        \ElevenLabs\Types\ReceptionConversationDetail::class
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
   * Stream the conversation's recording.
   *
   * @param string $conversationId ID of the conversation.
   * @param \ElevenLabs\Reception\Conversations\Requests\GetRecordingConversationsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return \Psr\Http\Message\StreamInterface The response body, read as it arrives. getContents() or (string) returns the whole body. Call close() if you stop reading early.
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function getRecording(
    string $conversationId,
    \ElevenLabs\Reception\Conversations\Requests\GetRecordingConversationsRequest $request,
    ?array $options = null
  ): \Psr\Http\Message\StreamInterface {
    $xiWorkspaceId = $request->xiWorkspaceId;

    $resolvedConfig = $this->getResolvedConfig($this->getRecordingConfig, $options);

    $response = $this->sendBinaryStreamRequest(
      'get',
      '/v1/reception/conversations/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($conversationId) .
        '/recording',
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

    $body = $response->getBody();

    if ($response->getStatusCode() >= 300) {
      $this->handleErrorResponse($response, $body->getContents(), [
        422 => [
          'modelClass' => \ElevenLabs\Types\HttpValidationError::class,
          'exceptionClass' => HttpValidationErrorException::class
        ]
      ]);
    }

    return $body;
  }
}
