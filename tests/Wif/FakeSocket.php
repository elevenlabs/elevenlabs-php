<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use ElevenLabs\Core\WebSocket\WebSocketConnection;
use ElevenLabs\Core\WebSocket\WebSocketFrame;

/** A WebSocket connection that replays queued frames. */
final class FakeSocket implements WebSocketConnection
{
  /** @param list<WebSocketFrame> $frames */
  public function __construct(public array $frames = [])
  {
  }

  public function sendText(string $data): void
  {
  }

  public function sendBinary(string $data): void
  {
  }

  public function receive(): ?WebSocketFrame
  {
    return array_shift($this->frames);
  }

  public function close(): void
  {
  }
}
