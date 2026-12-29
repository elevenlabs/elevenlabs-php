<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal HTTP for the built-in sources, and the checks every source token gets. */
final class SourceHttp
{
  public const MAX_SOURCE_TOKEN_BYTES = 16 * 1024;
  public const MAX_SOURCE_ANSWER_BYTES = 64 * 1024;
  public const SOURCE_REQUEST_TIMEOUT = 5.0;

  /**
   * The body of a 200, cut off at 64 KB; $what names the endpoint in errors. GitHub and STS honor the proxy
   * environment; metadata endpoints ($metadata) never use a proxy.
   *
   * @param array<string, string> $headers
   */
  public static function send(
    string $method,
    string $url,
    array $headers,
    ?string $body,
    bool $metadata,
    string $where,
    string $what
  ): string {
    try {
      $result = Http::send(
        $method,
        $url,
        $headers,
        $body,
        self::SOURCE_REQUEST_TIMEOUT,
        self::MAX_SOURCE_ANSWER_BYTES,
        $metadata
      );
    } catch (HttpFailure $e) {
      throw WorkloadIdentityException::sourceUnavailable($where . ': ' . $e->getMessage());
    }
    if ($result['status'] !== 200) {
      throw WorkloadIdentityException::sourceUnavailable($what . ' answered HTTP ' . $result['status']);
    }
    return $result['body'];
  }

  /** Decodes one JSON document; null when it is not valid JSON. */
  public static function decode(string $data): mixed
  {
    try {
      return json_decode($data, true, 512, JSON_THROW_ON_ERROR);
    } catch (\JsonException) {
      return null;
    }
  }

  /** The string field of a JSON object, or null. */
  public static function jsonString(string $data, string $field): ?string
  {
    $value = self::decode($data);
    if (!is_array($value) || array_is_list($value) && $value !== []) {
      return null;
    }
    return isset($value[$field]) && is_string($value[$field]) ? $value[$field] : null;
  }

  /** Trims and checks the value is one compact JWS under 16 KB, without quoting it on failure. */
  public static function checkJws(string $where, string $value): string
  {
    $token = trim($value);
    if (strlen($token) > self::MAX_SOURCE_TOKEN_BYTES) {
      throw WorkloadIdentityException::sourceUnavailable($where . ' returned a token over 16 KB');
    }
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
      throw WorkloadIdentityException::sourceUnavailable($where . ' did not return a single JWS');
    }
    foreach ($parts as $part) {
      if (!self::isBase64Url($part)) {
        throw WorkloadIdentityException::sourceUnavailable($where . ' did not return a single JWS');
      }
    }
    return $token;
  }

  private static function isBase64Url(string $part): bool
  {
    // Length 1 mod 4 is never valid base64.
    return $part !== '' && preg_match('/^[A-Za-z0-9_-]+$/', $part) === 1 && strlen($part) % 4 !== 1;
  }
}
