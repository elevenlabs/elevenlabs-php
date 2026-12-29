<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal POSTs to /v1/oidc/token with the spec's retries. */
final class Exchanger
{
  public const GRANT_TYPE = 'urn:ietf:params:oauth:grant-type:token-exchange';
  public const SUBJECT_TOKEN_TYPE = 'urn:ietf:params:oauth:token-type:jwt';
  public const EXCHANGE_TIMEOUT = 10.0;
  public const MAX_RETRY_AFTER = 10.0;
  public const JITTER = 0.2;
  public const MAX_EXCHANGE_BODY = 1 << 20;
  public const TRANSIENT_WAITS = [0.5, 1.0];
  public const RATE_LIMIT_WAITS = [1.0, 2.0, 4.0];

  private readonly string $url;
  /** @var \Closure(float): void Sleeps that many seconds; tests replace it. */
  public \Closure $sleeper;

  public function __construct(
    string $baseUrl,
    private readonly WorkloadIdentityCredentials $credentials,
    private readonly ExchangeTransport $transport
  ) {
    $base = preg_replace('/[?#].*$/s', '', $baseUrl);
    $this->url = rtrim((string) $base, '/') . '/v1/oidc/token';
    $this->sleeper = static function (float $seconds): void {
      usleep((int) ($seconds * 1e6));
    };
  }

  public function exchange(): ExchangeResult
  {
    $transientRetries = 0;
    $rateLimitRetries = 0;
    while (true) {
      $outcome = $this->attempt();
      if ($outcome instanceof ExchangeResult) {
        return $outcome;
      }
      [$kind, $value] = $outcome;
      if ($kind === 'rate_limited') {
        if ($rateLimitRetries >= count(self::RATE_LIMIT_WAITS)) {
          throw WorkloadIdentityException::exchangeUnavailable('rate limited (HTTP 429)');
        }
        $wait = $value ?? self::withJitter(self::RATE_LIMIT_WAITS[$rateLimitRetries]);
        $rateLimitRetries++;
      } else {
        if ($transientRetries >= count(self::TRANSIENT_WAITS)) {
          throw $value;
        }
        $wait = self::withJitter(self::TRANSIENT_WAITS[$transientRetries]);
        $transientRetries++;
      }
      ($this->sleeper)($wait);
    }
  }

  /** @return ExchangeResult|array{0: 'transient', 1: WorkloadIdentityException}|array{0: 'rate_limited', 1: ?float} */
  private function attempt(): ExchangeResult|array
  {
    try {
      $subjectToken = $this->fetchSourceToken();
    } catch (WorkloadIdentityException $e) {
      if ($e->isPermanent()) {
        throw $e;
      }
      return ['transient', $e];
    }
    $form = [
      'grant_type' => self::GRANT_TYPE,
      'subject_token' => $subjectToken,
      'subject_token_type' => self::SUBJECT_TOKEN_TYPE,
      'audience' => $this->credentials->pool,
      'resource' => $this->credentials->resource,
    ];
    if ($this->credentials->scope !== null) {
      $form['scope'] = $this->credentials->scope;
    }
    $sentAt = WifClock::now();
    try {
      $response = $this->transport->post(
        $this->url,
        http_build_query($form, '', '&', PHP_QUERY_RFC1738),
        self::EXCHANGE_TIMEOUT,
        self::MAX_EXCHANGE_BODY
      );
    } catch (HttpFailure $e) {
      return ['transient', WorkloadIdentityException::exchangeUnavailable($e->getMessage())];
    }
    $status = $response['status'];
    if ($status === 200) {
      return self::parseSuccess($response['body'], $sentAt);
    }
    if ($status === 400) {
      throw self::rejected($response['body'], $subjectToken);
    }
    if ($status === 429) {
      return ['rate_limited', self::retryAfter($response['retryAfter'])];
    }
    if ($status >= 500) {
      return ['transient', WorkloadIdentityException::exchangeUnavailable('HTTP ' . $status)];
    }
    throw WorkloadIdentityException::exchangeUnavailable('HTTP ' . $status);
  }

  /** One checked source token, or a WorkloadIdentityException. */
  public function fetchSourceToken(): string
  {
    $source = $this->credentials->tokenSource;
    if ($source instanceof BuiltInSource) {
      return SourceHttp::checkJws($source->describe(), $source->token());
    }
    $where = 'callback source';
    try {
      $token = $source->token();
    } catch (WorkloadIdentityException $e) {
      throw $e;
    } catch (\Throwable) {
      throw WorkloadIdentityException::sourceUnavailable($where . ' returned an error');
    }
    return SourceHttp::checkJws($where, $token);
  }

  public static function withJitter(float $seconds): float
  {
    return $seconds * (1 - self::JITTER + 2 * self::JITTER * (mt_rand() / mt_getrandmax()));
  }

  public static function retryAfter(?string $header): ?float
  {
    if ($header === null || !is_numeric(trim($header))) {
      return null;
    }
    return min(max((float) trim($header), 0.0), self::MAX_RETRY_AFTER);
  }

  public static function parseSuccess(string $body, float $sentAt): ExchangeResult
  {
    $malformed = WorkloadIdentityException::exchangeUnavailable('malformed 200 response');
    $fields = SourceHttp::decode($body);
    if (!is_array($fields) || (array_is_list($fields) && $fields !== [])) {
      throw $malformed;
    }
    $token = $fields['access_token'] ?? null;
    $expiresIn = $fields['expires_in'] ?? null;
    if (
      !is_string($token) || $token === '' ||
      !(is_int($expiresIn) || is_float($expiresIn)) || !($expiresIn > 0) || is_infinite((float) $expiresIn)
    ) {
      throw $malformed;
    }
    foreach (['issued_token_type', 'token_type'] as $required) {
      if (!is_string($fields[$required] ?? null) || $fields[$required] === '') {
        throw $malformed;
      }
    }
    // Optional in RFC 8693 when it matches the request, and only logged.
    $scope = $fields['scope'] ?? null;
    $scope = $scope === null ? '' : (is_string($scope) ? $scope : json_encode($scope));
    return new ExchangeResult($token, (float) $expiresIn, (string) $scope, $sentAt);
  }

  public static function rejected(string $body, string $subjectToken): WorkloadIdentityException
  {
    $fields = SourceHttp::decode($body); // A non-JSON 400 is still a rejection.
    // A server that echoes the submitted token must not turn it into an error field or a logged message.
    $redacted = static function (string $key) use ($fields, $subjectToken): ?string {
      $value = is_array($fields) ? ($fields[$key] ?? null) : null;
      return is_string($value) ? str_replace($subjectToken, '[redacted]', $value) : null;
    };
    $error = $redacted('error');
    $description = $redacted('error_description');
    $message = 'ElevenLabs WIF token exchange rejected (' . ($error ?? 'None') . '): ' . ($description ?? 'None');
    $claims = self::unverifiedClaims($subjectToken);
    if ($claims !== null) {
      $claim = static function (string $key) use ($claims): string {
        if (!array_key_exists($key, $claims)) {
          return 'None';
        }
        return is_string($claims[$key]) ? $claims[$key] : (string) json_encode($claims[$key], JSON_UNESCAPED_SLASHES);
      };
      $message .= ' Source token: iss=' . $claim('iss') . ' aud=' . $claim('aud') . ' sub=' . $claim('sub');
    }
    return new WorkloadIdentityException(
      WorkloadIdentityErrorCategory::ExchangeRejected,
      $message,
      $error,
      $description
    );
  }

  /** The source token's payload, decoded without verification, for error messages only. */
  private static function unverifiedClaims(string $token): ?array
  {
    $parts = explode('.', $token);
    if (count($parts) < 2) {
      return null;
    }
    $payload = base64_decode(strtr(rtrim($parts[1], '='), '-_', '+/'), true);
    $claims = $payload === false ? null : SourceHttp::decode($payload);
    return is_array($claims) && (!array_is_list($claims) || $claims === []) ? $claims : null;
  }
}
