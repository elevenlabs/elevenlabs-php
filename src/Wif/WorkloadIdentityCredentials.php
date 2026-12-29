<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/**
 * Workload identity federation settings: which pool and API key to exchange for, and where the workload's own ID
 * token comes from. Pass them as the client's 'workloadIdentity' option; it then sends a short-lived access token
 * instead of an API key.
 *
 *     $client = new ElevenLabs(options: ['workloadIdentity' => new WorkloadIdentityCredentials(
 *         pool: 'urn:elevenlabs-xi:workload_identity_federation:pool_123',
 *         resource: 'urn:elevenlabs-xi:api_key:key_123',
 *         tokenSource: TokenSources::githubActions(),
 *     )]);
 *
 * Invalid settings throw a WorkloadIdentityException with category config_invalid.
 */
final class WorkloadIdentityCredentials
{
  public const CONFIG_ENV = 'ELEVENLABS_WIF_CONFIG';
  private const CONFIG_TYPE = 'elevenlabs_workload_identity_federation';
  private const POOL_PREFIX = 'urn:elevenlabs-xi:workload_identity_federation:';
  private const RESOURCE_PREFIX = 'urn:elevenlabs-xi:api_key:';
  private const TOP_LEVEL_FIELDS = ['type', 'version', 'pool', 'resource', 'scope', 'token_source'];
  private const SOURCE_FIELDS = [
    'aws' => ['type', 'audience'],
    'azure' => ['type', 'audience', 'client_id'],
    'env' => ['type', 'name'],
    'file' => ['type', 'path', 'format', 'json_field'],
    'gcp' => ['type', 'audience'],
    'github_actions' => ['type', 'audience'],
  ];

  public readonly string $pool;
  public readonly string $resource;
  /** Optionally narrows the access token; several scopes are separated by spaces. */
  public readonly ?string $scope;
  public readonly TokenSource $tokenSource;
  /** @internal Where the credentials came from, for the debug log. */
  public readonly string $origin;
  /** @var list<array{0: string, 1: ?\WeakReference, 2: ?\WeakReference, 3: object}> Token caches, per client setup. */
  private array $bindings = [];

  /**
   * @param TokenSource|\Closure(): string $tokenSource A closure becomes a callback source.
   */
  public function __construct(
    string $pool,
    string $resource,
    TokenSource|\Closure $tokenSource,
    ?string $scope = null,
    string $origin = 'argument'
  ) {
    if (!str_starts_with($pool, self::POOL_PREFIX) || $pool === self::POOL_PREFIX) {
      throw WorkloadIdentityException::configInvalid('pool must start with ' . self::POOL_PREFIX);
    }
    if (!str_starts_with($resource, self::RESOURCE_PREFIX) || $resource === self::RESOURCE_PREFIX) {
      throw WorkloadIdentityException::configInvalid('resource must start with ' . self::RESOURCE_PREFIX);
    }
    if ($tokenSource instanceof \Closure) {
      $tokenSource = new CallbackSource($tokenSource);
    }
    $this->pool = $pool;
    $this->resource = $resource;
    $this->scope = $scope === null || $scope === '' ? null : $scope;
    // A built-in source without an audience gets a copy with the pool; the caller's object is left alone.
    $this->tokenSource = $tokenSource instanceof BuiltInSource ? $tokenSource->withDefaultAudience($pool) : $tokenSource;
    $this->origin = $origin;
  }

  /**
   * @internal The token cache for one client setup (base URL, HTTP client, logger), created by $create on first use.
   * Client and logger are held weakly; entries whose client or logger is gone are dropped.
   */
  public function binding(string $baseUrl, ?object $client, ?object $logger, \Closure $create): object
  {
    $alive = static fn(?\WeakReference $ref): bool => $ref === null || $ref->get() !== null;
    $this->bindings = array_values(array_filter(
      $this->bindings,
      static fn(array $b): bool => $alive($b[1]) && $alive($b[2])
    ));
    foreach ($this->bindings as [$base, $clientRef, $loggerRef, $auth]) {
      if ($base === $baseUrl && $clientRef?->get() === $client && $loggerRef?->get() === $logger) {
        return $auth;
      }
    }
    $auth = $create();
    $this->bindings[] = [
      $baseUrl,
      $client === null ? null : \WeakReference::create($client),
      $logger === null ? null : \WeakReference::create($logger),
      $auth,
    ];
    return $auth;
  }

  public function __toString(): string
  {
    return 'WorkloadIdentityCredentials{pool=' . $this->pool . ' resource=' . $this->resource . '}';
  }

  /** Reads a WIF config file; a relative file source path is relative to the config's directory. */
  public static function fromFile(string $path): self
  {
    $data = is_file($path) ? @file_get_contents($path) : false;
    if ($data === false) {
      throw WorkloadIdentityException::configInvalid(
        'cannot read ' . $path . ': ' . Files::reason($path)
      );
    }
    $real = realpath($path);
    $dir = dirname($real !== false ? $real : $path);
    return self::parse($data, $dir, 'WIF config ' . $path, $path . ' is not valid JSON');
  }

  /**
   * Parses a WIF config document; $baseDir anchors a relative file source path. Platforms loading tenant configs
   * should check pool and resource first.
   */
  public static function fromConfig(string $config, ?string $baseDir = null): self
  {
    return self::parse($config, $baseDir, 'WIF config object', 'the config is not valid JSON');
  }

  /** Reads the file ELEVENLABS_WIF_CONFIG names; null when the variable is unset. */
  public static function fromEnvironment(): ?self
  {
    $path = Env::get(self::CONFIG_ENV);
    return $path === null ? null : self::fromFile($path);
  }

  private static function parse(string $data, ?string $baseDir, string $origin, string $notJson): self
  {
    try {
      $config = json_decode($data, false, 512, JSON_THROW_ON_ERROR);
    } catch (\JsonException) {
      throw WorkloadIdentityException::configInvalid($notJson);
    }
    if (!$config instanceof \stdClass) {
      throw WorkloadIdentityException::configInvalid('the config must be a JSON object');
    }
    $fields = get_object_vars($config);
    self::rejectUnknown($fields, self::TOP_LEVEL_FIELDS, 'config');
    if (($fields['type'] ?? null) !== self::CONFIG_TYPE) {
      throw WorkloadIdentityException::configInvalid('type must be ' . self::CONFIG_TYPE);
    }
    $version = $fields['version'] ?? null;
    if (!(is_int($version) || is_float($version)) || $version != 1) {
      throw WorkloadIdentityException::configInvalid('version must be 1');
    }
    $pool = (string) self::stringField($fields, 'pool', '', true);
    $resource = (string) self::stringField($fields, 'resource', '', true);
    $scope = self::stringField($fields, 'scope', '', false);
    $source = $fields['token_source'] ?? null;
    if (!$source instanceof \stdClass) {
      throw WorkloadIdentityException::configInvalid('token_source is required');
    }
    return new self($pool, $resource, self::sourceFromConfig(get_object_vars($source), $pool, $baseDir), $scope, $origin);
  }

  /** @param array<string, mixed> $source */
  private static function sourceFromConfig(array $source, string $pool, ?string $baseDir): TokenSource
  {
    $kind = is_string($source['type'] ?? null) ? $source['type'] : '';
    if (!isset(self::SOURCE_FIELDS[$kind])) {
      throw WorkloadIdentityException::configInvalid(
        'token_source.type must be one of ' . implode(', ', array_keys(self::SOURCE_FIELDS))
      );
    }
    self::rejectUnknown($source, self::SOURCE_FIELDS[$kind], 'token_source');
    $prefix = 'token_source.';
    $audience = self::stringField($source, 'audience', $prefix, false) ?? $pool;
    switch ($kind) {
      case 'file':
        $path = (string) self::stringField($source, 'path', $prefix, true);
        if (!self::isAbsolute($path) && $baseDir !== null) {
          $path = rtrim($baseDir, '/\\') . DIRECTORY_SEPARATOR . $path;
        }
        $format = self::stringField($source, 'format', $prefix, false) ?? 'text';
        if ($format !== 'text' && $format !== 'json') {
          throw WorkloadIdentityException::configInvalid('token_source.format must be text or json');
        }
        return new FileSource($path, $format, self::stringField($source, 'json_field', $prefix, $format === 'json'));
      case 'env':
        return new EnvSource((string) self::stringField($source, 'name', $prefix, true));
      case 'github_actions':
        return new GitHubActionsSource($audience);
      case 'gcp':
        return new GcpSource($audience);
      case 'azure':
        return new AzureSource($audience, self::stringField($source, 'client_id', $prefix, false));
      default:
        return new AwsSource($audience);
    }
  }

  private static function isAbsolute(string $path): bool
  {
    return str_starts_with($path, '/') || str_starts_with($path, '\\') || preg_match('/^[A-Za-z]:[\\\\\/]/', $path) === 1;
  }

  /**
   * @param array<string, mixed> $object
   * @param list<string> $allowed
   */
  private static function rejectUnknown(array $object, array $allowed, string $where): void
  {
    $unknown = array_values(array_diff(array_map('strval', array_keys($object)), $allowed));
    if ($unknown !== []) {
      sort($unknown, SORT_STRING);
      throw WorkloadIdentityException::configInvalid('unknown field ' . $where . '.' . $unknown[0]);
    }
  }

  /**
   * The field's string value; null when absent or JSON null and not required.
   *
   * @param array<string, mixed> $object
   */
  private static function stringField(array $object, string $key, string $prefix, bool $required): ?string
  {
    $value = $object[$key] ?? null;
    if ($value === null) {
      if ($required) {
        throw WorkloadIdentityException::configInvalid($prefix . $key . ' is required');
      }
      return null;
    }
    if (!is_string($value) || $value === '') {
      throw WorkloadIdentityException::configInvalid($prefix . $key . ' must be a non-empty string');
    }
    return $value;
  }
}
