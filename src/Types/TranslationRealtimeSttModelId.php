<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * Speech-to-text model used to transcribe the source audio. 'scribe_v3_live_medical' improves accuracy on medical terminology.
 */
enum TranslationRealtimeSttModelId: string
{
  case ScribeV3Live = 'scribe_v3_live';
  case ScribeV3LiveMedical = 'scribe_v3_live_medical';
}
