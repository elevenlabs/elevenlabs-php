<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketDeletedEventResponseType: string
{
  case TicketDeleted = 'ticket_deleted';
}
