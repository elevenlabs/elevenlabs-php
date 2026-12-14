<?php

declare(strict_types=1);

namespace ElevenLabs\Types;

enum PostCallWebhookDeliveryReason: string
{
  case NotConfigured = 'not_configured';
  case WebhookDisabled = 'webhook_disabled';
  case WebhookAutoDisabled = 'webhook_auto_disabled';
  case WebhookNotFound = 'webhook_not_found';
  case ConfigurationError = 'configuration_error';
  case RedactionFailed = 'redaction_failed';
  case PersistentSession = 'persistent_session';
  case NoAudio = 'no_audio';
  case InternalError = 'internal_error';
  case Timeout = 'timeout';
  case ConnectionError = 'connection_error';
  case HttpError = 'http_error';
  case RetryQueueFull = 'retry_queue_full';
}
