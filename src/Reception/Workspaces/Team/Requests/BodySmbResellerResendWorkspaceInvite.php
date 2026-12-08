<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\Workspaces\Team\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class BodySmbResellerResendWorkspaceInvite extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Email address the invite was sent to.
   */
  #[JsonProperty('email', required: true)]
  public string $email;

  /**
   * @param array{
   *   email: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->email = $values['email'];

    $this->_dirtyFields = [
      'email' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'email',
      'contents' => $this->email
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
