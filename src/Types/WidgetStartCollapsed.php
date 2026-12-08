<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum WidgetStartCollapsed: string
{
  case Never = 'never';
  case Mobile = 'mobile';
  case Always = 'always';
}
