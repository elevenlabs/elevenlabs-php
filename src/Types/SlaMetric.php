<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum SlaMetric: string
{
  case FirstResponse = 'first_response';
  case Resolution = 'resolution';
  case NextResponse = 'next_response';
}
