<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketRequesterByUserIdRequestType: string
{
  case UserId = 'user_id';
}
