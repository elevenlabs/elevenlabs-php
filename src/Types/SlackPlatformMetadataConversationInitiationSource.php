<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum SlackPlatformMetadataConversationInitiationSource: string
{
  case SlackIntegration = 'slack_integration';
}
