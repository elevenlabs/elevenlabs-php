<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/**
 * @internal Forwards to the caller's PSR-3 logger, if one was passed. psr/log is not a dependency of this SDK, so
 * nothing here names its classes.
 */
final class WifLogger
{
  /** Weak: a cached token manager must not keep a dropped client's logger alive. */
  private readonly ?\WeakReference $logger;

  private function __construct(?object $logger)
  {
    $this->logger = $logger === null ? null : \WeakReference::create($logger);
  }

  /** The 'logger' option when it is a PSR-3 logger (its interface is then loaded already); otherwise a logger that drops everything. */
  public static function from(mixed $logger): self
  {
    return new self(interface_exists('Psr\Log\LoggerInterface', false) && $logger instanceof \Psr\Log\LoggerInterface ? $logger : null);
  }

  public function debug(string $message): void
  {
    $this->logger?->get()?->debug($message);
  }

  public function warning(string $message): void
  {
    $this->logger?->get()?->warning($message);
  }

  /** The wrapped logger, so clients with different loggers get their own token cache; null when none. */
  public function target(): ?object
  {
    return $this->logger?->get();
  }
}
