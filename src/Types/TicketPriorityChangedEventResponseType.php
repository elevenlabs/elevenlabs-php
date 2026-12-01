<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketPriorityChangedEventResponseType: string
{
  case PriorityChanged = 'priority_changed';
}
