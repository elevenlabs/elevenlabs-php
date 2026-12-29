<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** Categories from the WIF client behavior spec; identical in every SDK. */
enum WorkloadIdentityErrorCategory: string
{
  case ConfigInvalid = 'config_invalid';
  case SourceTokenUnavailable = 'source_token_unavailable';
  case ExchangeRejected = 'exchange_rejected';
  case ExchangeUnavailable = 'exchange_unavailable';
  case TokenRejected = 'token_rejected';
}
