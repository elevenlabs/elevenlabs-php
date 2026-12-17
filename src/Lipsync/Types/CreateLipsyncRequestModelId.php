<?php

declare(strict_types=1);

namespace ElevenLabs\Lipsync\Types;

/**
 * Identifier of the lipsync model to use.
 */
enum CreateLipsyncRequestModelId: string
{
  case ElevenLipsyncV1 = 'eleven_lipsync_v1';
}
