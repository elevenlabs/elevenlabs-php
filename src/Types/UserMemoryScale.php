<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * How much of a user's history an agent carries into the prompt.
 */
enum UserMemoryScale: string
{
  case Minimal = 'minimal';
  case Balanced = 'balanced';
  case Maximum = 'maximum';
}
