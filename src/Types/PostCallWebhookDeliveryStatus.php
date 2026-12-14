<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum PostCallWebhookDeliveryStatus: string
{
  case Delivered = 'delivered';
  case Retrying = 'retrying';
  case Failed = 'failed';
  case Skipped = 'skipped';
}
