<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

/**
 * `preparing` while the media is fetched and prepared, `queued` while it waits for a lipsync worker, `processing` while it is lipsynced, `completed` once the lipsynced video is ready, `rejected` when the source can't be lipsynced (too long, no audio, unreadable), or `failed`.
 */
enum LipsyncResponseStatus: string
{
  case Preparing = 'preparing';
  case Queued = 'queued';
  case Processing = 'processing';
  case Completed = 'completed';
  case Failed = 'failed';
  case Rejected = 'rejected';
}
