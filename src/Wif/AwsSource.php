<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/**
 * @internal Requests a web identity token from STS GetWebIdentityToken, signed with the workload's AWS credentials
 * (env keys, ECS or EKS Pod Identity container credentials, or EC2 instance metadata).
 */
final class AwsSource extends BuiltInSource
{
  private const IMDS_DEFAULT = 'http://169.254.169.254/';
  private const ECS_RELATIVE_HOST = '169.254.170.2';
  private const CONTAINER_TOKEN_FILE_ENV = 'AWS_CONTAINER_AUTHORIZATION_TOKEN_FILE';
  public const FORM_TYPE = 'application/x-www-form-urlencoded; charset=utf-8';
  /** The ECS and EKS Pod Identity agent addresses. */
  private const CONTAINER_HOSTS = ['169.254.170.2', '169.254.170.23', '[fd00:ec2::23]'];

  private ?string $imdsToken = null;
  /** @var ?\Closure(string): bool Whether an extension is loaded; tests replace it. */
  public static ?\Closure $extensionLoaded = null;

  public function __construct(public readonly ?string $audience)
  {
  }

  public function withDefaultAudience(string $pool): BuiltInSource
  {
    return $this->audience === null || $this->audience === '' ? new self($pool) : $this;
  }

  public function describe(): string
  {
    return 'aws source';
  }

  protected function fetch(): string
  {
    // Checked before any request: the STS answer is XML.
    if (!(self::$extensionLoaded ?? extension_loaded(...))('xmlreader')) {
      throw WorkloadIdentityException::configInvalid('the aws source needs the xmlreader extension');
    }
    self::rejectIrsa();
    $this->imdsToken = null;
    $imds = rtrim((string) Env::getOr('AWS_EC2_METADATA_SERVICE_ENDPOINT', self::IMDS_DEFAULT), '/') . '/latest/';
    $region = Env::getOr('AWS_REGION', Env::get('AWS_DEFAULT_REGION'));
    if ($region === null) {
      $region = $this->imds($imds, 'meta-data/placement/region');
    }
    $credentials = $this->resolveCredentials($imds);
    $endpoint = (string) Env::getOr('AWS_ENDPOINT_URL_STS', 'https://sts.' . $region . '.amazonaws.com');
    if (!Urls::isHttpsOrLoopback($endpoint)) {
      throw WorkloadIdentityException::sourceMisconfigured(
        'AWS_ENDPOINT_URL_STS must be https (plain http only on loopback)'
      );
    }
    // sign() signs an empty query, so a query here would only produce a signature STS rejects.
    if (parse_url($endpoint, PHP_URL_QUERY) !== null) {
      throw WorkloadIdentityException::sourceMisconfigured('AWS_ENDPOINT_URL_STS must not have a query');
    }
    $body = http_build_query([
      'Action' => 'GetWebIdentityToken',
      'Version' => '2011-06-15',
      'Audience.member.1' => (string) $this->audience,
      'SigningAlgorithm' => 'RS256',
      'DurationSeconds' => '300',
    ], '', '&', PHP_QUERY_RFC3986);
    $headers = self::sign($endpoint, $body, $credentials, $region, time());
    return self::webIdentityToken(
      SourceHttp::send('POST', $endpoint, $headers, $body, false, $this->describe(), 'STS')
    );
  }

  /** The WebIdentityToken element of an STS answer; DTDs are refused. */
  public static function webIdentityToken(string $answer): string
  {
    if (stripos($answer, '<!DOCTYPE') !== false || stripos($answer, '<!ENTITY') !== false) {
      throw WorkloadIdentityException::sourceUnavailable('STS response is not XML');
    }
    $reader = new \XMLReader();
    $previous = libxml_use_internal_errors(true);
    try {
      if (!@$reader->XML($answer, null, LIBXML_NONET)) {
        throw WorkloadIdentityException::sourceUnavailable('STS response is not XML');
      }
      $parsed = false;
      while (@$reader->read()) {
        $parsed = true;
        if ($reader->nodeType === \XMLReader::ELEMENT && $reader->localName === 'WebIdentityToken') {
          $value = $reader->readString();
          if ($value !== '') {
            return $value;
          }
        }
      }
      if (!$parsed) {
        throw WorkloadIdentityException::sourceUnavailable('STS response is not XML');
      }
    } finally {
      libxml_clear_errors();
      libxml_use_internal_errors($previous);
    }
    throw WorkloadIdentityException::sourceUnavailable('STS response has no WebIdentityToken');
  }

  /** EC2 instance metadata, IMDSv2 only; the session token is fetched on first use. */
  private function imds(string $base, string $path): string
  {
    $check = static function (string $url): string {
      if (Urls::origin($url) === null) {
        throw WorkloadIdentityException::sourceMisconfigured('AWS_EC2_METADATA_SERVICE_ENDPOINT is not a URL');
      }
      return $url;
    };
    if ($this->imdsToken === null) {
      $this->imdsToken = SourceHttp::send(
        'PUT',
        $check($base . 'api/token'),
        ['X-aws-ec2-metadata-token-ttl-seconds' => '300'],
        null,
        true,
        'aws source',
        'IMDS session token request'
      );
    }
    return trim(SourceHttp::send(
      'GET',
      $check($base . $path),
      ['X-aws-ec2-metadata-token' => $this->imdsToken],
      null,
      true,
      'aws source',
      'IMDS ' . $path
    ));
  }

  /** @return array{0: string, 1: string, 2: ?string} key id, secret, session token */
  private function resolveCredentials(string $imds): array
  {
    $keyId = Env::get('AWS_ACCESS_KEY_ID');
    $secret = Env::get('AWS_SECRET_ACCESS_KEY');
    if ($keyId !== null && $secret !== null) {
      return [$keyId, $secret, Env::get('AWS_SESSION_TOKEN')];
    }
    $fullUri = Env::get('AWS_CONTAINER_CREDENTIALS_FULL_URI');
    $relativeUri = Env::get('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI');
    if ($fullUri !== null || $relativeUri !== null) {
      $target = $fullUri !== null ? self::requireContainerUri($fullUri) : self::containerRelativeUrl((string) $relativeUri);
      $authorization = self::containerAuthorization();
      $headers = $authorization !== null ? ['Authorization' => $authorization] : [];
      $body = SourceHttp::send('GET', $target, $headers, null, true, 'aws source', 'ECS credentials endpoint');
      return self::parseCredentials($body, 'ECS credentials');
    }
    $roles = $this->imds($imds, 'meta-data/iam/security-credentials/');
    $role = trim(explode("\n", $roles, 2)[0]);
    if ($role === '') {
      throw WorkloadIdentityException::sourceUnavailable('IMDS lists no instance role');
    }
    return self::parseCredentials(
      $this->imds($imds, 'meta-data/iam/security-credentials/' . $role),
      'IMDS credentials'
    );
  }

  /**
   * Fails on an IRSA pod with no other credentials: IMDS would sign as the node role, which every pod on the node
   * shares, so fail instead of quietly using a different identity.
   */
  public static function rejectIrsa(): void
  {
    $hasOther = (Env::get('AWS_ACCESS_KEY_ID') !== null && Env::get('AWS_SECRET_ACCESS_KEY') !== null) ||
      Env::get('AWS_CONTAINER_CREDENTIALS_FULL_URI') !== null ||
      Env::get('AWS_CONTAINER_CREDENTIALS_RELATIVE_URI') !== null;
    if (Env::get('AWS_WEB_IDENTITY_TOKEN_FILE') !== null && !$hasOther) {
      throw WorkloadIdentityException::sourceMisconfigured(
        'AWS_WEB_IDENTITY_TOKEN_FILE is set: IRSA is not supported by the aws source;' .
          ' use a file source on that token file'
      );
    }
  }

  /**
   * The AWS SDKs' rule for a full container credentials URI: https, or http to loopback or to the ECS and EKS Pod
   * Identity agent addresses, so the authorization token never crosses a network in clear.
   */
  public static function requireContainerUri(string $uri): string
  {
    $origin = Urls::origin($uri);
    $ok = $origin !== null && !str_starts_with(strtolower($uri), 'ws') &&
      ($origin[0] === 'https' || Urls::isLoopback($origin[1]) || in_array($origin[1], self::CONTAINER_HOSTS, true));
    if (!$ok) {
      throw WorkloadIdentityException::sourceMisconfigured(
        'AWS_CONTAINER_CREDENTIALS_FULL_URI must be https, loopback, or an ECS or EKS container address'
      );
    }
    return $uri;
  }

  /** The ECS agent URL for a relative URI, which must be a path: anything else could move the host. */
  public static function containerRelativeUrl(string $relative): string
  {
    $url = 'http://' . self::ECS_RELATIVE_HOST . $relative;
    $parts = str_starts_with($relative, '/') ? parse_url($url) : false;
    if (
      !is_array($parts) ||
      ($parts['host'] ?? '') !== self::ECS_RELATIVE_HOST ||
      isset($parts['port']) ||
      isset($parts['user']) ||
      isset($parts['pass'])
    ) {
      throw WorkloadIdentityException::sourceMisconfigured(
        'AWS_CONTAINER_CREDENTIALS_RELATIVE_URI must be a path starting with /'
      );
    }
    return $url;
  }

  /** Reads AWS_CONTAINER_AUTHORIZATION_TOKEN_FILE (EKS Pod Identity) first, as the AWS SDKs do. */
  public static function containerAuthorization(): ?string
  {
    $file = Env::get(self::CONTAINER_TOKEN_FILE_ENV);
    if ($file === null) {
      return Env::get('AWS_CONTAINER_AUTHORIZATION_TOKEN');
    }
    $data = Files::readAtMost($file, SourceHttp::MAX_SOURCE_TOKEN_BYTES + 1);
    if ($data === null) {
      throw WorkloadIdentityException::sourceUnavailable(
        self::CONTAINER_TOKEN_FILE_ENV . ' ' . $file . ': ' . Files::reason($file)
      );
    }
    if (strlen($data) > SourceHttp::MAX_SOURCE_TOKEN_BYTES) {
      throw WorkloadIdentityException::sourceUnavailable(self::CONTAINER_TOKEN_FILE_ENV . ' is over 16 KB');
    }
    $token = trim($data);
    if ($token === '') {
      throw WorkloadIdentityException::sourceUnavailable(self::CONTAINER_TOKEN_FILE_ENV . ' is empty');
    }
    return $token;
  }

  /** @return array{0: string, 1: string, 2: ?string} */
  private static function parseCredentials(string $body, string $where): array
  {
    $node = SourceHttp::decode($body);
    $text = static fn(string $field): ?string => is_array($node) && isset($node[$field]) &&
      is_string($node[$field]) && $node[$field] !== '' ? $node[$field] : null;
    $keyId = $text('AccessKeyId');
    $secret = $text('SecretAccessKey');
    if ($keyId === null || $secret === null) {
      throw WorkloadIdentityException::sourceUnavailable($where . ' response is malformed');
    }
    return [$keyId, $secret, $text('Token')];
  }

  /**
   * SigV4 headers for an STS POST. It uses wall-clock time, never the WIF test clock.
   *
   * @param array{0: string, 1: string, 2: ?string} $credentials
   * @return array<string, string>
   */
  public static function sign(string $endpoint, string $body, array $credentials, string $region, int $at): array
  {
    [$keyId, $secret, $sessionToken] = $credentials;
    $amzDate = gmdate('Ymd\THis\Z', $at);
    $date = substr($amzDate, 0, 8);
    $headers = [
      'content-type' => self::FORM_TYPE,
      'host' => self::hostHeader($endpoint),
      'x-amz-date' => $amzDate,
    ];
    if ($sessionToken !== null) {
      $headers['x-amz-security-token'] = $sessionToken;
    }
    ksort($headers, SORT_STRING);
    $canonicalHeaders = '';
    foreach ($headers as $name => $value) {
      $canonicalHeaders .= $name . ':' . preg_replace('/\s+/', ' ', trim($value)) . "\n";
    }
    $signedHeaders = implode(';', array_keys($headers));
    $path = parse_url($endpoint, PHP_URL_PATH);
    $canonicalRequest = implode("\n", [
      'POST',
      is_string($path) && $path !== '' ? $path : '/',
      '',
      $canonicalHeaders,
      $signedHeaders,
      hash('sha256', $body),
    ]);
    $scope = $date . '/' . $region . '/sts/aws4_request';
    $stringToSign = implode("\n", ['AWS4-HMAC-SHA256', $amzDate, $scope, hash('sha256', $canonicalRequest)]);
    $key = 'AWS4' . $secret;
    foreach ([$date, $region, 'sts', 'aws4_request'] as $part) {
      $key = hash_hmac('sha256', $part, $key, true);
    }
    $signature = hash_hmac('sha256', $stringToSign, $key);
    $out = [
      'Content-Type' => self::FORM_TYPE,
      'Host' => $headers['host'],
      'X-Amz-Date' => $amzDate,
      'Authorization' => 'AWS4-HMAC-SHA256 Credential=' . $keyId . '/' . $scope .
        ', SignedHeaders=' . $signedHeaders . ', Signature=' . $signature,
    ];
    if ($sessionToken !== null) {
      $out['X-Amz-Security-Token'] = $sessionToken;
    }
    return $out;
  }

  /** The Host header: the port only when it is not the scheme's default. */
  public static function hostHeader(string $url): string
  {
    $parts = parse_url($url);
    $host = strtolower((string) ($parts['host'] ?? ''));
    $scheme = strtolower((string) ($parts['scheme'] ?? 'https'));
    $port = $parts['port'] ?? null;
    $default = $scheme === 'https' ? 443 : 80;
    return $port !== null && $port !== $default ? $host . ':' . $port : $host;
  }
}
