<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketStatusChangedEventResponseType: string
{
  case StatusChanged = 'status_changed';
}
