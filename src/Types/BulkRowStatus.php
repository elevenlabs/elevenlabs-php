<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum BulkRowStatus: string
{
  case Pending = 'pending';
  case Running = 'running';
  case Succeeded = 'succeeded';
  case Failed = 'failed';
}
