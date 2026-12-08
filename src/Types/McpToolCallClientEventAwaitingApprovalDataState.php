<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum McpToolCallClientEventAwaitingApprovalDataState: string
{
  case AwaitingApproval = 'awaiting_approval';
}
