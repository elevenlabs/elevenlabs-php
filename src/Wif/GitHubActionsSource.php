<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal Requests a GitHub Actions OIDC token; the job needs the id-token: write permission. */
final class GitHubActionsSource extends BuiltInSource
{
  private const URL_ENV = 'ACTIONS_ID_TOKEN_REQUEST_URL';
  private const TOKEN_ENV = 'ACTIONS_ID_TOKEN_REQUEST_TOKEN';

  public function __construct(public readonly ?string $audience)
  {
  }

  public function withDefaultAudience(string $pool): BuiltInSource
  {
    return $this->audience === null || $this->audience === '' ? new self($pool) : $this;
  }

  public function describe(): string
  {
    return 'github_actions source';
  }

  protected function fetch(): string
  {
    $requestUrl = Env::get(self::URL_ENV);
    $requestToken = Env::get(self::TOKEN_ENV);
    if ($requestUrl === null || $requestToken === null) {
      $missing = $requestUrl === null && $requestToken === null
        ? self::URL_ENV . ' and ' . self::TOKEN_ENV
        : ($requestUrl === null ? self::URL_ENV : self::TOKEN_ENV);
      throw WorkloadIdentityException::sourceMisconfigured($missing . ' not set');
    }
    // The request token is a bearer credential: never sent over plain http off loopback.
    if (!Urls::isHttpsOrLoopback($requestUrl)) {
      throw WorkloadIdentityException::sourceMisconfigured(
        self::URL_ENV . ' must be https (plain http only on loopback)'
      );
    }
    $url = Query::set($requestUrl, ['audience' => (string) $this->audience]);
    $body = SourceHttp::send(
      'GET',
      $url,
      ['Authorization' => 'Bearer ' . $requestToken],
      null,
      false,
      $this->describe(),
      $this->describe()
    );
    $value = SourceHttp::jsonString($body, 'value');
    if ($value === null) {
      throw WorkloadIdentityException::sourceUnavailable($this->describe() . ' response has no value');
    }
    return $value;
  }
}
