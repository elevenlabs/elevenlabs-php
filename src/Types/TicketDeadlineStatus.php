<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketDeadlineStatus: string
{
  case Overdue = 'overdue';
  case OnTrack = 'on_track';
}
