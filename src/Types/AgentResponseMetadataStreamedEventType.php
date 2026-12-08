<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum AgentResponseMetadataStreamedEventType: string
{
  case AgentResponseMetadata = 'agent_response_metadata';
}
