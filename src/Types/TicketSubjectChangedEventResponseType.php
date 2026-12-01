<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum TicketSubjectChangedEventResponseType: string
{
  case SubjectChanged = 'subject_changed';
}
