<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\BillingPeriods;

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
class BillingPeriodsClient extends BaseService
{
  /** @var array|null Method-level configuration for list */
  protected ?array $listConfig = null;

  /** @var array|null Method-level configuration for get */
  protected ?array $getConfig = null;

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
   * Closed billing periods for each workspace attributed to the caller's reseller: the tier's allowance and what was used against it, as of the close. With cursor-based pagination over workspaces
   *
   * @param \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\ListBillingPeriodsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionResellerWorkspacesBillingPeriodsResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function list(
    \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\ListBillingPeriodsRequest $request = new \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\ListBillingPeriodsRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionResellerWorkspacesBillingPeriodsResponse {
    $periods = $request->periods;
    $endedAfterUnix = $request->endedAfterUnix;
    $cursor = $request->cursor;
    $pageSize = $request->pageSize;

    Validator::validateNumber($periods, 'periods', min: 1, max: 12);
    Validator::validateNumber($endedAfterUnix, 'ended_after_unix', min: 0);
    Validator::validateNumber($pageSize, 'page_size', min: 1, max: 100);

    $resolvedConfig = $this->getResolvedConfig($this->listConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/reseller/workspaces/billing-periods',
      array_merge(
        [
          'query' => [
            'periods' => $periods,
            'ended_after_unix' => $endedAfterUnix,
            'cursor' => $cursor,
            'page_size' => $pageSize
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
        \ElevenLabs\Types\ReceptionResellerWorkspacesBillingPeriodsResponse::class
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
   * Closed billing periods for one workspace
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\GetBillingPeriodsRequest $request Request parameters
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionResellerWorkspaceBillingPeriods
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    string $workspaceId,
    \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\GetBillingPeriodsRequest $request = new \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\GetBillingPeriodsRequest(),
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionResellerWorkspaceBillingPeriods {
    $periods = $request->periods;
    $endedAfterUnix = $request->endedAfterUnix;

    Validator::validateNumber($periods, 'periods', min: 1, max: 12);
    Validator::validateNumber($endedAfterUnix, 'ended_after_unix', min: 0);

    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId) .
        '/billing-periods',
      array_merge(
        [
          'query' => [
            'periods' => $periods,
            'ended_after_unix' => $endedAfterUnix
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
        \ElevenLabs\Types\ReceptionResellerWorkspaceBillingPeriods::class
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
