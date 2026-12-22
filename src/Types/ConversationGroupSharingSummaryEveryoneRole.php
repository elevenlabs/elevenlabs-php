<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum ConversationGroupSharingSummaryEveryoneRole: string
{
  case Admin = 'admin';
  case Editor = 'editor';
  case Commenter = 'commenter';
  case Viewer = 'viewer';
}
