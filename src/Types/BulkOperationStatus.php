<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum BulkOperationStatus: string
{
  case Pending = 'pending';
  case Running = 'running';
  case Completed = 'completed';
  case CompletedWithErrors = 'completed_with_errors';
  case Failed = 'failed';
}
