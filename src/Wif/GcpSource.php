<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal Requests an ID token for the attached service account from the GCE metadata server. */
final class GcpSource extends BuiltInSource
{
  private const HOST_ENV = 'GCE_METADATA_HOST';
  private const DEFAULT_HOST = 'metadata.google.internal';
  /** A host name or IP address, IPv6 in brackets, with an optional port. */
  private const HOST_AND_PORT = '/^(?:[A-Za-z0-9.-]+|\[[0-9A-Fa-f:.]+\])(?::[0-9]{1,5})?$/D';

  public function __construct(public readonly ?string $audience)
  {
  }

  public function withDefaultAudience(string $pool): BuiltInSource
  {
    return $this->audience === null || $this->audience === '' ? new self($pool) : $this;
  }

  public function describe(): string
  {
    return 'gcp source';
  }

  protected function fetch(): string
  {
    $host = Env::getOr(self::HOST_ENV, self::DEFAULT_HOST);
    // A value with a path, user info or other URL parts would move the request elsewhere.
    if (preg_match(self::HOST_AND_PORT, (string) $host) !== 1) {
      throw WorkloadIdentityException::sourceMisconfigured(self::HOST_ENV . ' is not a host');
    }
    $url = Query::set(
      'http://' . $host . '/computeMetadata/v1/instance/service-accounts/default/identity',
      ['audience' => (string) $this->audience, 'format' => 'full']
    );
    return SourceHttp::send(
      'GET',
      $url,
      ['Metadata-Flavor' => 'Google'],
      null,
      true,
      $this->describe(),
      $this->describe()
    );
  }
}
