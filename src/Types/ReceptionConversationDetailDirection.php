<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum ReceptionConversationDetailDirection: string
{
  case Inbound = 'inbound';
  case Outbound = 'outbound';
}
