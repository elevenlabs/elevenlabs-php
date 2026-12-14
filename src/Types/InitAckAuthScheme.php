<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * Authentication scheme the Speech Engine server used to verify the inbound WebSocket upgrade ('ml-dsa-44', 'hs256', or 'none').
 */
enum InitAckAuthScheme: string
{
  case MlDsa44 = 'ml-dsa-44';
  case Hs256 = 'hs256';
  case None = 'none';
}
