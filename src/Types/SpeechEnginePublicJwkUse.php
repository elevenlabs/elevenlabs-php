<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * Public key use.
 */
enum SpeechEnginePublicJwkUse: string
{
  case Sig = 'sig';
}
