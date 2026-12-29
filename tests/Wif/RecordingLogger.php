<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use Psr\Log\AbstractLogger;

final class RecordingLogger extends AbstractLogger
{
  /** @var list<string> */
  public array $lines = [];

  public function log($level, string|\Stringable $message, array $context = []): void
  {
    $this->lines[] = $level . ' ' . $message;
  }

  public function text(): string
  {
    return implode("\n", $this->lines);
  }
}
