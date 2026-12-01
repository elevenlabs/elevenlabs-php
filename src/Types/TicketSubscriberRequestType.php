<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketSubscriberRequestType: string
{
  case HumanAgent = 'human_agent';
}
