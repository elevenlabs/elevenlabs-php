<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketSubscribersChangedEventResponseType: string
{
  case SubscribersChanged = 'subscribers_changed';
}
