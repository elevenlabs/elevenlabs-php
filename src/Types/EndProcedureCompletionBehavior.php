<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum EndProcedureCompletionBehavior: string
{
  case Continue_ = 'continue';
  case EndTurn = 'end_turn';
}
