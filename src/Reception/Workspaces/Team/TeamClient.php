<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\Team;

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
class TeamClient extends BaseService
{
  /** @var array|null Method-level configuration for get */
  protected ?array $getConfig = null;

  /** @var array|null Method-level configuration for invite */
  protected ?array $inviteConfig = null;

  /** @var array|null Method-level configuration for resendInvite */
  protected ?array $resendInviteConfig = null;

  /** @var array|null Method-level configuration for revokeInvite */
  protected ?array $revokeInviteConfig = null;

  /** @var array|null Method-level configuration for removeMember */
  protected ?array $removeMemberConfig = null;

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
   * Set method-level configuration for invite.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setInviteConfig(array $config): static
  {
    $this->inviteConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for resendInvite.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setResendInviteConfig(array $config): static
  {
    $this->resendInviteConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for revokeInvite.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setRevokeInviteConfig(array $config): static
  {
    $this->revokeInviteConfig = $config;
    return $this;
  }

  /**
   * Set method-level configuration for removeMember.
   *
   * @param array $config Configuration overrides for this method
   * @return $this
   */
  public function setRemoveMemberConfig(array $config): static
  {
    $this->removeMemberConfig = $config;
    return $this;
  }

  /**
   * The workspace's members, pending invites and team cap.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function get(
    string $workspaceId,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse {
    $resolvedConfig = $this->getResolvedConfig($this->getConfig, $options);

    $response = $this->sendRequest(
      'get',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId) .
        '/team',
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
        \ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse::class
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
   * Email an invite to join the workspace, within the plan's team limit. Returns the updated team.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param \ElevenLabs\Types\CreateTeamInviteRequest $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function invite(
    string $workspaceId,
    \ElevenLabs\Types\CreateTeamInviteRequest $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->inviteConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId) .
        '/team/invites',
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
        \ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse::class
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
   * Email a pending invite again. Returns the updated team.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param \ElevenLabs\Reception\Workspaces\Team\Requests\BodySmbResellerResendWorkspaceInvite $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function resendInvite(
    string $workspaceId,
    \ElevenLabs\Reception\Workspaces\Team\Requests\BodySmbResellerResendWorkspaceInvite $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->resendInviteConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId) .
        '/team/invites/resend',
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
        \ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse::class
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
   * Cancel a pending invite, freeing its seat. Returns the updated team.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param \ElevenLabs\Reception\Workspaces\Team\Requests\BodySmbResellerRevokeWorkspaceInvite $request Request body
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function revokeInvite(
    string $workspaceId,
    \ElevenLabs\Reception\Workspaces\Team\Requests\BodySmbResellerRevokeWorkspaceInvite $request,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse {
    $request->validate();

    $resolvedConfig = $this->getResolvedConfig($this->revokeInviteConfig, $options);

    $response = $this->sendRequest(
      'post',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId) .
        '/team/invites/revoke',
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
        \ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse::class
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
   * Remove a member from the workspace. Their seat goes to a suspended member, if any. Returns the updated team.
   *
   * @param string $workspaceId ID of the customer workspace. Returned when you provision one; list them with `GET /v1/reception/reseller/workspaces`.
   * @param string $userId User ID of the member to remove
   * @param ?array{
   *   baseUrl?: string,
   *   maxRetries?: int,
   *   timeout?: float,
   *   headers?: array<string, string>,
   *   queryParameters?: array<string, mixed>,
   *   bodyProperties?: array<string, mixed>,
   * } $options
   * @return ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse
   * @throws \ElevenLabs\Exceptions\ElevenlabsException
   * @throws \ElevenLabs\Exceptions\ElevenlabsApiException
   */
  public function removeMember(
    string $workspaceId,
    string $userId,
    ?array $options = null
  ): ?\ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse {
    $resolvedConfig = $this->getResolvedConfig($this->removeMemberConfig, $options);

    $response = $this->sendRequest(
      'delete',
      '/v1/reception/reseller/workspaces/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($workspaceId) .
        '/team/members/' .
        \ElevenLabs\Core\Client\RawClient::encodePathParam($userId),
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
        \ElevenLabs\Types\ReceptionResellerWorkspaceTeamResponse::class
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
