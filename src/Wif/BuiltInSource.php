<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal A source the SDK ships; it throws WorkloadIdentityException only. */
abstract class BuiltInSource implements TokenSource
{
  /** Names the source in errors. */
  abstract public function describe(): string;

  /** The source with the pool as audience when it has none; this one when it needs no audience. */
  public function withDefaultAudience(string $pool): BuiltInSource
  {
    return $this;
  }

  final public function token(): string
  {
    return $this->fetch();
  }

  abstract protected function fetch(): string;
}
