<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * JSON Web Key type (RFC 9964 Algorithm Key Pair).
 */
enum SpeechEnginePublicJwkKty: string
{
  case Akp = 'AKP';
}
