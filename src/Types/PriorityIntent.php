<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum PriorityIntent: string
{
  case Emergency = 'emergency';
  case Urgent = 'urgent';
  case Normal = 'normal';
}
