<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use ElevenLabs\Core\WebSocket\WebSocketConnection;

/** @internal Adds the WIF token to a WebSocket handshake and watches the socket for auth_error. */
final class WorkloadIdentityHandshake
{
  /**
   * The handshake headers to send, and the token cache and token to watch the socket with (null: nothing to watch).
   * A non-empty Authorization the caller set is kept and costs no exchange; an empty one sends no credential.
   *
   * @param array<string, string> $headers
   * @return array{0: array<string, string>, 1: ?array{0: TokenManager, 1: string}}
   */
  public static function authorize(WorkloadIdentityAuth $auth, string $url, array $headers): array
  {
    $authorization = null;
    foreach ($headers as $name => $value) {
      if (strcasecmp($name, 'xi-api-key') === 0) {
        unset($headers[$name]);
      } elseif (strcasecmp($name, 'Authorization') === 0) {
        $authorization = $value;
        if ($value === '') {
          unset($headers[$name]);
        }
      }
    }
    if ($authorization !== null) {
      return [$headers, null];
    }
    $manager = $auth->managerFor($url);
    if ($manager === null) {
      return [$headers, null];
    }
    if (!Urls::isHttpsOrLoopback($url)) {
      throw WorkloadIdentityException::configInvalid('the request URL must be https (plain http only on loopback)');
    }
    $token = $manager->get();
    $headers['Authorization'] = 'Bearer ' . $token;
    return [$headers, [$manager, $token]];
  }

  /** @param ?array{0: TokenManager, 1: string} $watch */
  public static function watch(WebSocketConnection $connection, ?array $watch): WebSocketConnection
  {
    return $watch === null ? $connection : new AuthErrorWatcher($connection, $watch[0], $watch[1]);
  }
}
