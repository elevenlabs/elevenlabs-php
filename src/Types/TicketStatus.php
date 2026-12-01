<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketStatus: string
{
  case Open = 'open';
  case Pending = 'pending';
  case Waiting = 'waiting';
  case Resolved = 'resolved';
}
