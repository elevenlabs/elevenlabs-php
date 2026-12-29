<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal Reads the source token from an environment variable on every exchange. */
final class EnvSource extends BuiltInSource
{
  public function __construct(public readonly string $name)
  {
    if ($name === '') {
      throw WorkloadIdentityException::configInvalid('token_source.name is required');
    }
  }

  public function describe(): string
  {
    return 'env source ' . $this->name;
  }

  protected function fetch(): string
  {
    $value = Env::get($this->name);
    if ($value === null) {
      throw WorkloadIdentityException::sourceMisconfigured($this->name . ' is unset or empty');
    }
    return $value;
  }
}
