<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * JWT signing algorithm (NIST FIPS 204 / RFC 9964).
 */
enum SpeechEnginePublicJwkAlg: string
{
  case MlDsa44 = 'ML-DSA-44';
}
