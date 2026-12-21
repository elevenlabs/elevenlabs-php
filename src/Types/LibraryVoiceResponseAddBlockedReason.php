<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum LibraryVoiceResponseAddBlockedReason: string
{
  case CustomRatesDisabledByWorkspace = 'custom_rates_disabled_by_workspace';
}
