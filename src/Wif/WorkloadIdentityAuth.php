<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use ElevenLabs\Core\Client\HttpClientBuilder;
use ElevenLabs\Environments;
use Psr\Http\Client\ClientInterface;

/**
 * @internal Wires workload identity federation into a client; the client's HTTP transport and WebSocket connector
 * use it. Pass credentials as the client's 'workloadIdentity' option instead of calling it.
 */
final class WorkloadIdentityAuth
{
  public const API_KEY_ENV = 'ELEVENLABS_API_KEY';

  /** @var ?\WeakMap<WorkloadIdentityCredentials, array<string, self>> One token cache per credentials and client setup. */
  private static ?\WeakMap $shared = null;
  /** @var array<string, WorkloadIdentityCredentials> Credentials read from ELEVENLABS_WIF_CONFIG, by file and content. */
  private static array $fromEnvironment = [];

  /** @var array<string, TokenManager> Token caches for the ElevenLabs environment hosts, created on first use. */
  private array $environmentManagers = [];

  private function __construct(
    public readonly WorkloadIdentityCredentials $credentials,
    public readonly string $baseUrl,
    public readonly TokenManager $manager,
    private readonly ExchangeTransport $transport,
    private readonly WifLogger $logger
  ) {
  }

  /**
   * Applies the credential precedence to the client options: an API key or WIF credentials passed in, then
   * ELEVENLABS_API_KEY, then the config file ELEVENLABS_WIF_CONFIG names. Returns null for API key mode. The client's
   * HTTP transport and WebSocket connector get the same instance, so they share one token.
   *
   * @param array<string, mixed> $options
   */
  public static function fromOptions(array $options, bool $log = true): ?self
  {
    $logger = WifLogger::from($options['logger'] ?? null);
    $credentials = $options['workloadIdentity'] ?? null;
    if ($credentials !== null && !$credentials instanceof WorkloadIdentityCredentials) {
      throw WorkloadIdentityException::configInvalid(
        'the workloadIdentity option must be a ' . WorkloadIdentityCredentials::class
      );
    }
    // The client constructor puts ELEVENLABS_API_KEY into the headers when no key is passed, so that value alone
    // does not count as passed.
    $headerKey = self::header($options['headers'] ?? [], 'xi-api-key');
    $envKey = Env::get(self::API_KEY_ENV);
    $apiKeyPassed = $headerKey !== null && $headerKey !== '' && $headerKey !== $envKey;
    if ($credentials !== null) {
      if ($apiKeyPassed) {
        throw WorkloadIdentityException::configInvalid(
          'pass either an API key or workload identity credentials, not both'
        );
      }
    } elseif ($apiKeyPassed) {
      $log && $logger->debug('ElevenLabs credentials: argument');
      return null;
    } elseif ($envKey !== null) {
      if ($log) {
        $logger->debug('ElevenLabs credentials: env ' . self::API_KEY_ENV);
        if (Env::get(WorkloadIdentityCredentials::CONFIG_ENV) !== null) {
          $logger->warning(self::API_KEY_ENV . ' is set, so ' . WorkloadIdentityCredentials::CONFIG_ENV . ' is ignored');
        }
      }
      return null;
    } else {
      $credentials = self::credentialsFromEnvironment();
      if ($credentials === null) {
        return null;
      }
    }

    $base = $options['baseUrl'] ?? Environments::Production->value;
    $baseUrl = rtrim($base instanceof Environments ? $base->value : (string) $base, '/');
    Urls::requireHttpsOrLoopback($baseUrl, 'the client base URL');
    $log && $logger->debug('ElevenLabs credentials: ' . $credentials->origin . ' (pool ' . $credentials->pool . ')');

    $client = ($options['client'] ?? null) instanceof ClientInterface ? $options['client'] : null;
    $key = $baseUrl . '|' . ($client === null ? '-' : spl_object_id($client)) . '|' . $logger->id();
    self::$shared ??= new \WeakMap();
    $known = self::$shared[$credentials] ?? [];
    if (!isset($known[$key])) {
      $transport = $client === null
        ? new ExchangeTransport()
        : new ExchangeTransport($client, HttpClientBuilder::requestFactory(), HttpClientBuilder::streamFactory());
      $known[$key] = new self(
        $credentials,
        $baseUrl,
        new TokenManager(new Exchanger($baseUrl, $credentials, $transport), $logger),
        $transport,
        $logger
      );
      self::$shared[$credentials] = $known;
    }
    return $known[$key];
  }

  /**
   * The token cache for requests to $url's origin: the client's base URL, or one of the ElevenLabs environment
   * hosts, since ElevenLabs::setBaseUrl() moves the services without telling the transport. Each host has its
   * own cache and exchange. Null for any other origin, which gets no token.
   */
  public function managerFor(string $url): ?TokenManager
  {
    if (Urls::sameOrigin($url, $this->baseUrl)) {
      return $this->manager;
    }
    foreach (Environments::cases() as $environment) {
      if (Urls::sameOrigin($url, $environment->value)) {
        return $this->environmentManagers[$environment->value] ??= new TokenManager(
          new Exchanger($environment->value, $this->credentials, $this->transport),
          $this->logger
        );
      }
    }
    return null;
  }

  /**
   * The value of header $name, matched case-insensitively; null when absent.
   *
   * @param array<mixed> $headers
   */
  public static function header(array $headers, string $name): ?string
  {
    foreach ($headers as $key => $value) {
      if (is_string($key) && strcasecmp($key, $name) === 0 && $value !== null) {
        return is_array($value) ? implode(', ', array_map('strval', $value)) : (string) $value;
      }
    }
    return null;
  }

  private static function credentialsFromEnvironment(): ?WorkloadIdentityCredentials
  {
    $path = Env::get(WorkloadIdentityCredentials::CONFIG_ENV);
    if ($path === null) {
      return null;
    }
    $data = is_file($path) ? @file_get_contents($path) : false;
    $key = $path . '|' . ($data === false ? '' : hash('sha256', $data));
    return self::$fromEnvironment[$key] ??= WorkloadIdentityCredentials::fromFile($path);
  }

  /** Forgets shared token caches; tests only. */
  public static function reset(): void
  {
    self::$shared = null;
    self::$fromEnvironment = [];
  }
}
