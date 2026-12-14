<?php

declare(strict_types=1);

namespace ElevenLabs\SpeechToSpeech\Types;

/**
 * Only usable with Voice Changer v2 models. "speech" matches the source register to the voice; "singing" keeps the sung key (octave lock) and renders with the singing model.
 */
enum SpeechToSpeechStreamRequestVoiceChangerMode: string
{
  case Speech = 'speech';
  case Singing = 'singing';
}
