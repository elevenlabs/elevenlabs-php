<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use Psr\Http\Message\StreamInterface;

/** A non-seekable body that never ends: $head, then spaces; reading over 1 MB fails the test. */
final class EndlessStream implements StreamInterface
{
  public int $served = 0;

  public function __construct(private readonly string $head)
  {
  }

  public function read(int $length): string
  {
    if ($this->served > 1 << 20) {
      throw new \RuntimeException('drained past 1 MB');
    }
    $chunk = substr($this->head, $this->served, $length);
    $chunk .= str_repeat(' ', $length - strlen($chunk));
    $this->served += $length;
    return $chunk;
  }

  public function eof(): bool
  {
    return false;
  }

  public function isSeekable(): bool
  {
    return false;
  }

  public function isReadable(): bool
  {
    return true;
  }

  public function __toString(): string
  {
    return '';
  }

  public function close(): void
  {
  }

  public function detach()
  {
    return null;
  }

  public function getSize(): ?int
  {
    return null;
  }

  public function tell(): int
  {
    return $this->served;
  }

  public function seek(int $offset, int $whence = SEEK_SET): void
  {
    throw new \RuntimeException('not seekable');
  }

  public function rewind(): void
  {
    throw new \RuntimeException('not seekable');
  }

  public function isWritable(): bool
  {
    return false;
  }

  public function write(string $string): int
  {
    throw new \RuntimeException('not writable');
  }

  public function getContents(): string
  {
    throw new \RuntimeException('endless');
  }

  public function getMetadata(?string $key = null)
  {
    return null;
  }
}
