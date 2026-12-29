<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/**
 * @internal Forwards to the caller's PSR-3 logger, if one was passed. psr/log is not a dependency of this SDK, so
 * nothing here names its classes.
 */
final class WifLogger
{
  private function __construct(private readonly ?object $logger)
  {
  }

  /** The 'logger' option when it is a PSR-3 logger (its interface is then loaded already); otherwise a logger that drops everything. */
  public static function from(mixed $logger): self
  {
    return new self(interface_exists('Psr\Log\LoggerInterface', false) && $logger instanceof \Psr\Log\LoggerInterface ? $logger : null);
  }

  public function debug(string $message): void
  {
    $this->logger?->debug($message);
  }

  public function warning(string $message): void
  {
    $this->logger?->warning($message);
  }

  /** Identifies the wrapped logger, so clients with different loggers get their own token cache. */
  public function id(): int
  {
    return $this->logger === null ? 0 : spl_object_id($this->logger);
  }
}
