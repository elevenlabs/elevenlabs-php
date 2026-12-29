<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/**
 * @internal One HTTP request through ext-curl, for the sources and the SDK's own exchange transport: no redirects,
 * one deadline for the whole request, and the body cut off at a limit as it arrives.
 */
final class Http
{
  /**
   * @param array<string, string> $headers
   * @param bool $noProxy Link-local metadata endpoints: a proxy would answer with its own instance's identity.
   * @return array{status: int, body: string, retryAfter: ?string}
   * @throws HttpFailure on a transport failure
   */
  public static function send(
    string $method,
    string $url,
    array $headers,
    ?string $body,
    float $timeoutSeconds,
    int $maxBytes,
    bool $noProxy
  ): array {
    if (!function_exists('curl_init')) {
      throw WorkloadIdentityException::configInvalid('workload identity needs the curl extension');
    }
    $received = '';
    $truncated = false;
    $retryAfter = null;
    $lines = [];
    foreach ($headers as $name => $value) {
      $lines[] = $name . ': ' . $value;
    }
    // curl adds "Expect: 100-continue" to larger POSTs, which costs a round trip.
    $lines[] = 'Expect:';
    $handle = curl_init();
    $options = [
      CURLOPT_URL => $url,
      CURLOPT_CUSTOMREQUEST => $method,
      CURLOPT_HTTPHEADER => $lines,
      CURLOPT_FOLLOWLOCATION => false,
      CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
      CURLOPT_TIMEOUT_MS => (int) ($timeoutSeconds * 1000),
      CURLOPT_CONNECTTIMEOUT_MS => (int) ($timeoutSeconds * 1000),
      CURLOPT_NOSIGNAL => true,
      CURLOPT_HEADERFUNCTION => static function ($h, string $line) use (&$retryAfter): int {
        if (stripos($line, 'retry-after:') === 0) {
          $retryAfter = trim(substr($line, strlen('retry-after:')));
        }
        return strlen($line);
      },
      CURLOPT_WRITEFUNCTION => static function ($h, string $chunk) use (&$received, &$truncated, $maxBytes): int {
        $room = $maxBytes - strlen($received);
        if (strlen($chunk) > $room) {
          $received .= substr($chunk, 0, max($room, 0));
          $truncated = true;
          return 0; // stops the transfer: the rest is never read
        }
        $received .= $chunk;
        return strlen($chunk);
      },
    ];
    if ($body !== null) {
      $options[CURLOPT_POSTFIELDS] = $body;
    } elseif ($method === 'PUT' || $method === 'POST') {
      $options[CURLOPT_POSTFIELDS] = '';
    }
    if ($noProxy) {
      $options[CURLOPT_PROXY] = '';
    }
    curl_setopt_array($handle, $options);
    $ok = curl_exec($handle);
    $errno = curl_errno($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    if (PHP_VERSION_ID < 80000) {
      curl_close($handle);
    }
    if ($ok === false && !($truncated && $errno === CURLE_WRITE_ERROR)) {
      throw new HttpFailure($errno === CURLE_OPERATION_TIMEDOUT ? 'timed out' : 'request failed');
    }
    return ['status' => $status, 'body' => $received, 'retryAfter' => $retryAfter];
  }
}
