<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal Requests a managed identity token from Azure VM IMDS (VMs and scale sets). */
final class AzureSource extends BuiltInSource
{
  private const IMDS_ENV = 'AZURE_POD_IDENTITY_AUTHORITY_HOST';
  private const IMDS_DEFAULT = 'http://169.254.169.254';
  /** Set by Azure App Service, Functions and Container Apps, whose managed identity endpoint is not VM IMDS. */
  private const APP_IDENTITY_ENV = 'IDENTITY_ENDPOINT';

  public function __construct(public readonly ?string $audience, public readonly ?string $clientId)
  {
  }

  public function withDefaultAudience(string $pool): BuiltInSource
  {
    return $this->audience === null || $this->audience === '' ? new self($pool, $this->clientId) : $this;
  }

  public function describe(): string
  {
    return 'azure source';
  }

  protected function fetch(): string
  {
    $override = Env::get(self::IMDS_ENV);
    // App Service, Functions and Container Apps have no VM IMDS: without this, the fetch would time out.
    if ($override === null && Env::get(self::APP_IDENTITY_ENV) !== null) {
      throw WorkloadIdentityException::sourceMisconfigured(
        self::APP_IDENTITY_ENV . ' is set: App Service, Functions and Container Apps' .
          ' are not supported by the azure source; use a callback source'
      );
    }
    $base = rtrim($override ?? self::IMDS_DEFAULT, '/');
    $parts = parse_url($base);
    if (!is_array($parts) || !isset($parts['scheme'], $parts['host']) || $parts['host'] === '') {
      throw WorkloadIdentityException::sourceMisconfigured(self::IMDS_ENV . ' is not a URL');
    }
    $origin = $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
    $params = ['api-version' => '2018-02-01', 'resource' => (string) $this->audience];
    if ($this->clientId !== null && $this->clientId !== '') {
      $params['client_id'] = $this->clientId;
    }
    $url = Query::set($origin . ($parts['path'] ?? '') . '/metadata/identity/oauth2/token', $params);
    $body = SourceHttp::send('GET', $url, ['Metadata' => 'true'], null, true, $this->describe(), $this->describe());
    $value = SourceHttp::jsonString($body, 'access_token');
    if ($value === null) {
      throw WorkloadIdentityException::sourceUnavailable($this->describe() . ' response has no access_token');
    }
    return $value;
  }
}
