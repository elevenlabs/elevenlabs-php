<?php

declare(strict_types=1);

namespace ElevenLabs\TextToVoice\Types;

/**
 * Model to use for the remix. Possible values: eleven_ttv_v3, eleven_ttv_v4.
 */
enum VoiceRemixRequestModelModelId: string
{
  case ElevenTtvV3 = 'eleven_ttv_v3';
  case ElevenTtvV4 = 'eleven_ttv_v4';
}
