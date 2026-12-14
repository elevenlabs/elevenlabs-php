<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum UsageChannel: string
{
  case Phone = 'phone';
  case WebVoice = 'web_voice';
  case HumanFirst = 'human_first';
  case ChatMessage = 'chat_message';
}
