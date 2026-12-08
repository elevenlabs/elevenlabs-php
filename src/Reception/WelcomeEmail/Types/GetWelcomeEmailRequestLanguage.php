<?php

declare(strict_types=1);

namespace ElevenLabs\Reception\WelcomeEmail\Types;

enum GetWelcomeEmailRequestLanguage: string
{
  case En = 'en';
  case PtBr = 'pt-br';
}
