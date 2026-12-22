<?php

declare(strict_types=1);

namespace ElevenLabs\Agents\Branches\Requests;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class BodyRevertABranchToAVersionV1ConvaiAgentsAgentIdBranchesBranchIdRevertPost extends
  JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * Version of the agent whose content the branch goes back to.
   */
  #[JsonProperty('version_id', required: true)]
  public string $versionId;

  /**
   * Tip version of the branch the caller last saw. If the branch has a different tip when the revert runs, nothing changes and the request fails with 409 `branch_tip_changed`: load the branch again and retry.
   */
  #[JsonProperty('expected_tip_version_id', required: true)]
  public string $expectedTipVersionId;

  /**
   * @param array{
   *   versionId: string,
   *   expectedTipVersionId: string,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->versionId = $values['versionId'];
    $this->expectedTipVersionId = $values['expectedTipVersionId'];

    $this->_dirtyFields = [
      'version_id' => true,
      'expected_tip_version_id' => true
    ];
  }

  public function toMultipart(): array
  {
    $parts = [];
    $parts[] = [
      'name' => 'version_id',
      'contents' => $this->versionId
    ];

    $parts[] = [
      'name' => 'expected_tip_version_id',
      'contents' => $this->expectedTipVersionId
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
