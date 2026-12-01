<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketRequesterBySlackRequestType: string
{
  case Slack = 'slack';
}
