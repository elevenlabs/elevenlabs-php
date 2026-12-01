<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketEventVisibility: string
{
  case Public_ = 'public';
  case Internal = 'internal';
}
