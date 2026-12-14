<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * Whether the agent says a short line before it runs a sub-agent. 'force' always asks it to, 'off' never does.
 */
enum SubagentConfigOutputPreToolSpeech: string
{
  case Force = 'force';
  case Off = 'off';
}
