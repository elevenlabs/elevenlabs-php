<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use Psr\Http\Message\StreamInterface;

/**
 * @internal A non-seekable body whose first bytes were already read: returns them, then reads on from the
 * original stream, without copying the rest anywhere. Typed for psr/http-message 1.1 and 2.0.
 */
final class PrefixedStream implements StreamInterface
{
  private int $offset = 0;

  public function __construct(private string $prefix, private readonly StreamInterface $tail)
  {
  }

  public function __toString(): string
  {
    try {
      return $this->getContents();
    } catch (\Throwable) {
      return '';
    }
  }

  public function close(): void
  {
    $this->prefix = '';
    $this->tail->close();
  }

  public function detach()
  {
    $this->prefix = '';
    return $this->tail->detach();
  }

  public function getSize(): ?int
  {
    return null;
  }

  public function tell(): int
  {
    return $this->offset;
  }

  public function eof(): bool
  {
    return $this->prefix === '' && $this->tail->eof();
  }

  public function isSeekable(): bool
  {
    return false;
  }

  public function seek(int $offset, int $whence = SEEK_SET): void
  {
    throw new \RuntimeException('Stream is not seekable');
  }

  public function rewind(): void
  {
    throw new \RuntimeException('Stream is not seekable');
  }

  public function isWritable(): bool
  {
    return false;
  }

  public function write(string $string): int
  {
    throw new \RuntimeException('Stream is not writable');
  }

  public function isReadable(): bool
  {
    return true;
  }

  public function read(int $length): string
  {
    if ($this->prefix !== '') {
      $chunk = substr($this->prefix, 0, $length);
      $this->prefix = (string) substr($this->prefix, strlen($chunk));
    } else {
      $chunk = $this->tail->read($length);
    }
    $this->offset += strlen($chunk);
    return $chunk;
  }

  public function getContents(): string
  {
    $contents = $this->prefix . $this->tail->getContents();
    $this->prefix = '';
    $this->offset += strlen($contents);
    return $contents;
  }

  public function getMetadata(?string $key = null)
  {
    return $this->tail->getMetadata($key);
  }
}
