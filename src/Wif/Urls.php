<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal URL rules shared by the sources, the exchange and the request hooks. */
final class Urls
{
  /** localhost or a loopback IP literal; never resolves a name. */
  public static function isLoopback(string $host): bool
  {
    $h = $host;
    if (str_starts_with($h, '[') && str_ends_with($h, ']')) {
      $h = substr($h, 1, -1);
    }
    if (strcasecmp($h, 'localhost') === 0) {
      return true;
    }
    if (filter_var($h, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
      return str_starts_with($h, '127.');
    }
    if (filter_var($h, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false) {
      $packed = inet_pton($h);
      if ($packed === false) {
        return false;
      }
      if ($packed === str_repeat("\0", 15) . "\1") {
        return true;
      }
      // An IPv4-mapped loopback address, ::ffff:127.x.y.z.
      return substr($packed, 0, 12) === str_repeat("\0", 10) . "\xff\xff" && $packed[12] === "\x7f";
    }
    return false;
  }

  /** Lower-case scheme, host and effective port of an absolute http(s) or ws(s) URL; null when it is not one. */
  public static function origin(string $url): ?array
  {
    $parts = parse_url($url);
    if (!is_array($parts) || !isset($parts['scheme'], $parts['host']) || $parts['host'] === '') {
      return null;
    }
    $scheme = strtolower($parts['scheme']);
    $scheme = match ($scheme) {
      'ws' => 'http',
      'wss' => 'https',
      default => $scheme,
    };
    if ($scheme !== 'http' && $scheme !== 'https') {
      return null;
    }
    $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);
    return [$scheme, strtolower($parts['host']), $port];
  }

  /** Plain http is allowed only on loopback, so the conformance harness can run. */
  public static function isHttpsOrLoopback(?string $url): bool
  {
    $origin = $url === null ? null : self::origin($url);
    return $origin !== null && ($origin[0] === 'https' || self::isLoopback($origin[1]));
  }

  public static function requireHttpsOrLoopback(?string $url, string $what): void
  {
    if (!self::isHttpsOrLoopback($url)) {
      throw WorkloadIdentityException::configInvalid($what . ' must be https (plain http only on loopback)');
    }
  }

  public static function sameOrigin(string $a, string $b): bool
  {
    $x = self::origin($a);
    return $x !== null && $x === self::origin($b);
  }
}
