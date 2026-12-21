<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum ReceptionKnowledgeGapStatus: string
{
  case Open = 'open';
  case Answered = 'answered';
  case Dismissed = 'dismissed';
}
