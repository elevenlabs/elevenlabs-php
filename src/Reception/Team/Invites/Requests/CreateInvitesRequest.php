<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Team\Invites\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Types\CreateTeamInviteRequest;

class CreateInvitesRequest extends JsonSerializableType
{
  /**
   * @var string $xiWorkspaceId The customer workspace a reseller's API key acts on.
   */
  public string $xiWorkspaceId;

  /**
   * @var CreateTeamInviteRequest $body
   */
  public CreateTeamInviteRequest $body;

  /**
   * @param array{
   *   xiWorkspaceId: string,
   *   body: CreateTeamInviteRequest,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->xiWorkspaceId = $values['xiWorkspaceId'];
    $this->body = $values['body'];
  }

  /**
   * @return array<string, mixed>
   */
  public function jsonSerialize(): array
  {
    return $this->body->jsonSerialize();
  }
}
