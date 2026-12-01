<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

use ElevenLabs\Core\Json\JsonSerializableType;
use ElevenLabs\Core\Json\ReflectiveSerialization;
use ElevenLabs\Core\Json\JsonProperty;

/**
 * The reflective deserializer reconstructs this model with `new static($values)`, so a subclass has
 * to keep a constructor it can call with one associative array.
 *
 * @phpstan-consistent-constructor
 */
class SlackPlatformMetadata extends JsonSerializableType
{
  use ReflectiveSerialization;

  /**
   * @var ?value-of<\ElevenLabs\Types\SlackPlatformMetadataConversationInitiationSource>
   */
  #[JsonProperty('conversation_initiation_source')]
  public ?string $conversationInitiationSource;

  #[JsonProperty('channel_id', required: true)]
  public string $channelId;

  #[JsonProperty('thread_ts', required: true)]
  public string $threadTs;

  #[JsonProperty('slack_user_id', required: true)]
  public string $slackUserId;

  #[JsonProperty('team_id', required: true)]
  public string $teamId;

  #[JsonProperty('trigger_message_ts', required: true)]
  public string $triggerMessageTs;

  #[JsonProperty('channel_type', required: true)]
  public ?string $channelType;

  /**
   * @param array{
   *   channelId: string,
   *   threadTs: string,
   *   slackUserId: string,
   *   teamId: string,
   *   triggerMessageTs: string,
   *   channelType: ?string,
   *   conversationInitiationSource?: ?value-of<\ElevenLabs\Types\SlackPlatformMetadataConversationInitiationSource>,
   * } $values
   */
  public function __construct(array $values)
  {
    $this->conversationInitiationSource =
      $values['conversationInitiationSource'] ?? 'slack_integration';
    $this->channelId = $values['channelId'];
    $this->threadTs = $values['threadTs'];
    $this->slackUserId = $values['slackUserId'];
    $this->teamId = $values['teamId'];
    $this->triggerMessageTs = $values['triggerMessageTs'];
    $this->channelType = $values['channelType'];

    $this->_dirtyFields = [
      'channel_id' => true,
      'thread_ts' => true,
      'slack_user_id' => true,
      'team_id' => true,
      'trigger_message_ts' => true,
      'channel_type' => true
    ];
    if (array_key_exists('conversationInitiationSource', $values)) {
      $this->_dirtyFields['conversation_initiation_source'] = true;
    }
  }

  public function toMultipart(): array
  {
    $parts = [];
    if ($this->conversationInitiationSource !== null) {
      $parts[] = [
        'name' => 'conversation_initiation_source',
        'contents' => $this->conversationInitiationSource
      ];
    }

    $parts[] = [
      'name' => 'channel_id',
      'contents' => $this->channelId
    ];

    $parts[] = [
      'name' => 'thread_ts',
      'contents' => $this->threadTs
    ];

    $parts[] = [
      'name' => 'slack_user_id',
      'contents' => $this->slackUserId
    ];

    $parts[] = [
      'name' => 'team_id',
      'contents' => $this->teamId
    ];

    $parts[] = [
      'name' => 'trigger_message_ts',
      'contents' => $this->triggerMessageTs
    ];

    $parts[] = [
      'name' => 'channel_type',
      'contents' => $this->channelType
    ];

    return $parts;
  }

  public function validate(): void
  {
  }
}
