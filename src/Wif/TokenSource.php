<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/**
 * Produces the workload's ID token, one per call; the SDK exchanges it for an ElevenLabs access token. Implement
 * it, or pass a closure to TokenSources::callback(), for platforms the built-in sources in TokenSources do not
 * cover. PHP cannot interrupt a running callback, so it has no time limit: give it its own timeouts.
 */
interface TokenSource
{
  /** Returns one source ID token, a compact JWS. */
  public function token(): string;
}
