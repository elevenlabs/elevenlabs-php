<?php

declare(strict_types=1);

namespace ElevenLabs\Dubbing\Project\Types;

enum ModelId1: string
{
  case DubbingV1 = 'dubbing_v1';
  case DubbingV2 = 'dubbing_v2';
  case DubbingV25 = 'dubbing_v2.5';
}
