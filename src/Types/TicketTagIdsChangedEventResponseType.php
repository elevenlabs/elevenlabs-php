<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketTagIdsChangedEventResponseType: string
{
  case TagIdsChanged = 'tag_ids_changed';
}
