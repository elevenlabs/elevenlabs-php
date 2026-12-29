<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal Bounded reads and path-free failure reasons. */
final class Files
{
  /** Up to $limit bytes of the file; null when it cannot be read. */
  public static function readAtMost(string $path, int $limit): ?string
  {
    $handle = @fopen($path, 'rb');
    if ($handle === false) {
      return null;
    }
    try {
      $data = '';
      while (strlen($data) < $limit && !feof($handle)) {
        $chunk = fread($handle, min(8192, $limit - strlen($data)));
        if ($chunk === false) {
          return null;
        }
        $data .= $chunk;
      }
      return $data;
    } finally {
      fclose($handle);
    }
  }

  /** A file error's reason without the path, which the message already names. */
  public static function reason(string $path): string
  {
    if (!file_exists($path)) {
      return 'no such file or directory';
    }
    if (!is_readable($path)) {
      return 'permission denied';
    }
    return 'unreadable';
  }
}
