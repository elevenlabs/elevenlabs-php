<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * `processing` while the media is being prepared and lipsynced, `completed` once the lipsynced video is ready, or `failed`.
 */
enum LipsyncResponseStatus: string
{
  case Preparing = 'preparing';
  case Queued = 'queued';
  case Processing = 'processing';
  case Completed = 'completed';
  case Failed = 'failed';
}
