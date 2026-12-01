<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum ResellerWorkspaceSort: string
{
  case Newest = 'newest';
  case Oldest = 'oldest';
  case Name = 'name';
}
