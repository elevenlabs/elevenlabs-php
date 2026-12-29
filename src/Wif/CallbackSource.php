<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal */
final class CallbackSource implements TokenSource
{
  public function __construct(private readonly \Closure $callback)
  {
  }

  public function token(): string
  {
    $token = ($this->callback)();
    if (!is_string($token)) {
      throw WorkloadIdentityException::sourceUnavailable('callback source returned ' . get_debug_type($token));
    }
    return $token;
  }
}
