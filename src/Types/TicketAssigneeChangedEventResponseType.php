<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketAssigneeChangedEventResponseType: string
{
  case AssigneeChanged = 'assignee_changed';
}
