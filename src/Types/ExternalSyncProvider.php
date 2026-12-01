<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum ExternalSyncProvider: string
{
  case GoogleDrive = 'google_drive';
  case Sharepoint = 'sharepoint';
}
