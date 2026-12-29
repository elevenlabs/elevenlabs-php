<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use ElevenLabs\Core\WebSocket\WebSocketConnection;
use ElevenLabs\Core\WebSocket\WebSocketFrame;

/**
 * @internal Drops the token a handshake used when the server answers it with an auth_error message: the realtime
 * servers accept the handshake, send auth_error and close instead of answering 401. The next connect then
 * exchanges a fresh token.
 */
final class AuthErrorWatcher implements WebSocketConnection
{
  private const MAX_WATCHED_MESSAGE = 4 * 1024;

  private bool $done = false;

  public function __construct(
    private readonly WebSocketConnection $inner,
    private readonly TokenManager $manager,
    private readonly string $token
  ) {
  }

  public function sendText(string $data): void
  {
    $this->inner->sendText($data);
  }

  public function sendBinary(string $data): void
  {
    $this->inner->sendBinary($data);
  }

  public function receive(): ?WebSocketFrame
  {
    $frame = $this->inner->receive();
    if ($frame !== null && !$this->done && !$frame->isBinary && self::isAuthError($frame->data)) {
      $this->done = true;
      $this->manager->invalidate($this->token);
    }
    return $frame;
  }

  public function close(): void
  {
    $this->inner->close();
  }

  public static function isAuthError(string $text): bool
  {
    if (strlen($text) > self::MAX_WATCHED_MESSAGE || !str_contains($text, 'auth_error')) {
      return false;
    }
    $message = SourceHttp::decode($text);
    return is_array($message) && ($message['message_type'] ?? null) === 'auth_error';
  }
}
