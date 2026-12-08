<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum KeytermsUpdateRejectedReason: string
{
  case TooManyTerms = 'too_many_terms';
  case TooManyCharacters = 'too_many_characters';
  case InvalidKeyterm = 'invalid_keyterm';
}
