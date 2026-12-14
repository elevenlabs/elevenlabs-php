<?php

declare(strict_types=1);

namespace ElevenLabs\_FernRoot_;

use ElevenLabs\Services\BaseService;
use ElevenLabs\Core\Json\JsonApiRequest;
use ElevenLabs\Core\Client\HttpMethod;
use ElevenLabs\Utils\Serializer;

/**
 * Service class containing API endpoint methods.
 *
 * This class extends the base service to provide typed methods for specific API operations.
 * Each method corresponds to an API endpoint and handles request serialization,
 * execution, and response deserialization.
 */
class _FernRoot_Client extends BaseService
{
  /** @var array|null Method-level configuration for deleteV1SupportTicketsTicketId */
  protected ?array $deleteV1SupportTicketsTicketIdConfig = null;

  /**
   * Set method-level configuration for deleteV1SupportTicketsTicketId.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setDeleteV1SupportTicketsTicketIdConfig(array $config): static
  {
    $this->deleteV1SupportTicketsTicketIdConfig = $config;
    return $this;
  }

  /**
   * @param string $ticketId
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
  public function deleteV1SupportTicketsTicketId(string $ticketId, ?array $options = null): void
  {
    $resolvedConfig = $this->getResolvedConfig(
      $this->deleteV1SupportTicketsTicketIdConfig,
      $options
    );
    $response = $this->sendJsonRequest(
      new JsonApiRequest(
        baseUrl: $this->getBaseUrl($resolvedConfig),
        path: '/v1/support/tickets/' .
          \ElevenLabs\Core\Client\RawClient::encodePathParam($ticketId),
        method: HttpMethod::DELETE
      ),
      $resolvedConfig
    );
  }
}
