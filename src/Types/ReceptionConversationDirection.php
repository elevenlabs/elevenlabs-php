<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum ReceptionConversationDirection: string
{
  case Inbound = 'inbound';
  case Outbound = 'outbound';
}
