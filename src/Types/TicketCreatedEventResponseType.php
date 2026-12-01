<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketCreatedEventResponseType: string
{
  case TicketCreated = 'ticket_created';
}
