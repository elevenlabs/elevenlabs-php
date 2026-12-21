<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum ReceptionTranscriptRole: string
{
  case Receptionist = 'receptionist';
  case Caller = 'caller';
}
