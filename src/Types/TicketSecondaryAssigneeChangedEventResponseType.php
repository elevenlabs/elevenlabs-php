<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketSecondaryAssigneeChangedEventResponseType: string
{
  case SecondaryAssigneeChanged = 'secondary_assignee_changed';
}
