<?php

declare(strict_types=1);

namespace ElevenLabs\CustomerSupport\Requesters;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;
use ElevenLabs\Utils\Validator;

/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class RequestersClient extends BaseService
{
  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

  /** @var array|null Method-level configuration for syncSlack */
  protected ?array $syncSlackConfig = null;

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
   * Set method-level configuration for syncSlack.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setSyncSlackConfig(array $config): static
  {
    $this->syncSlackConfig = $config;
    return $this;
  }

  /**
   * List active Agents Users for the workspace as support requesters. Requires support read permission.
   *
   * @param \ElevenLabs\CustomerSupport\Requesters\Requests\ListRequestersRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\PaginatedResultTicketRequesterResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(
    \ElevenLabs\CustomerSupport\Requesters\Requests\ListRequestersRequest $request = new \ElevenLabs\CustomerSupport\Requesters\Requests\ListRequestersRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\PaginatedResultTicketRequesterResponse {
    $ids = $request->ids;
    $pageSize = $request->pageSize;
    $cursor = $request->cursor;

    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);
    $response = $this->sendJsonRequest(
      new JsonApiRequest(
        baseUrl: $this->getBaseUrl($resolvedConfig),
        path: '/v1/support/requesters',
        method: HttpMethod::GET,
        query: [
          'ids' => $ids,
          'page_size' => $pageSize,
          'cursor' => $cursor
        ]
      ),
      $resolvedConfig
    );
    $data = $response->getBody()->getContents();

    try {
      $result = Serializer::deserialize(
        $data,
        \ElevenLabs\Types\PaginatedResultTicketRequesterResponse::class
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
   * Import the members of a connected Slack workspace as support requesters. Requires support write permission.
   *
   * @param \ElevenLabs\CustomerSupport\Requesters\Requests\SyncSlackRequestersRequest $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\SyncSlackRequestersResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function syncSlack(
    \ElevenLabs\CustomerSupport\Requesters\Requests\SyncSlackRequestersRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\SyncSlackRequestersResponse {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->syncSlackConfig, $options);
    $response = $this->sendJsonRequest(
      new JsonApiRequest(
        baseUrl: $this->getBaseUrl($resolvedConfig),
        path: '/v1/support/requesters/sync/slack',
        method: HttpMethod::POST,
        body: $request
      ),
      $resolvedConfig
    );
    $data = $response->getBody()->getContents();

    try {
      $result = Serializer::deserialize(
        $data,
        \ElevenLabs\Types\SyncSlackRequestersResponse::class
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
