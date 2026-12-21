<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * Where a conversation's usage last stood against its allowance.
 */
enum ReceptionUsageState: string
{
  case WithinAllowance = 'within_allowance';
  case Overage = 'overage';
  case Stopped = 'stopped';
}
