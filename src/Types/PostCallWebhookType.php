<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum PostCallWebhookType: string
{
  case Transcript = 'transcript';
  case UnredactedTranscript = 'unredacted_transcript';
  case Audio = 'audio';
  case UnredactedAudio = 'unredacted_audio';
}
