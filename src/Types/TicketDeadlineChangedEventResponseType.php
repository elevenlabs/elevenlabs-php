<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketDeadlineChangedEventResponseType: string
{
  case DeadlineChanged = 'deadline_changed';
}
