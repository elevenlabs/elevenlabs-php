<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;
use ElevenLabs\Core\Types\ArrayType;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class ReceptionResellerWorkspaceTeamResponse extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var \ElevenLabs\Types\ReceptionTeamMemberResponse[]
   */
  #[
    JsonProperty('members', required: true),
    ArrayType([\ElevenLabs\Types\ReceptionTeamMemberResponse::class])
  ]
  public array $members;

  /**
   * @var \ElevenLabs\Types\ReceptionTeamInviteResponse[]
   */
  #[
    JsonProperty('invites', required: true),
    ArrayType([\ElevenLabs\Types\ReceptionTeamInviteResponse::class])
  ]
  public array $invites;

  #[JsonProperty('max_team_members', required: true)]
  public int $maxTeamMembers;

  /**
   * Members plus pending invites, as the invite check counts them.
   */
  #[JsonProperty('seats_used', required: true)]
  public int $seatsUsed;

  /**
   * @param array{
   *   members: \ElevenLabs\Types\ReceptionTeamMemberResponse[],
   *   invites: \ElevenLabs\Types\ReceptionTeamInviteResponse[],
   *   maxTeamMembers: int,
   *   seatsUsed: int,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->members = $values['members'];
    $this->invites = $values['invites'];
    $this->maxTeamMembers = $values['maxTeamMembers'];
    $this->seatsUsed = $values['seatsUsed'];

    $this->_dirtyFields = [
      'members' => true,
      'invites' => true,
      'max_team_members' => true,
      'seats_used' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'members',
      'contents' => json_encode($this->members),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'invites',
      'contents' => json_encode($this->invites),
      'headers' => ['Content-Type' => 'application/json']
    ];

    $parts[] = [
      'name' => 'max_team_members',
      'contents' => (string) $this->maxTeamMembers
    ];

    $parts[] = [
      'name' => 'seats_used',
      'contents' => (string) $this->seatsUsed
    ];

    return $parts;
  }

  public function validate(): void
  {
    foreach ($this->members as $item) {
      $item->validate();
    }
    foreach ($this->invites as $item) {
      $item->validate();
    }
  }
}
