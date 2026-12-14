<?php

declare(strict_types=1);

namespace ElevenLabs\SpeechToSpeech\Types;

enum SpeechToSpeechStreamRequestTargetAccent: string
{
  case American = 'american';
  case British = 'british';
  case Australian = 'australian';
  case Canadian = 'canadian';
  case Indian = 'indian';
  case Nigerian = 'nigerian';
  case Scottish = 'scottish';
  case SouthAfrican = 'south_african';
}
