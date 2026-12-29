<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use Psr\Log\LoggerInterface;

/** @internal Holds one base URL's access token in memory and refreshes it lazily. */
final class TokenManager
{
  public const MAX_REFRESH_MARGIN = 300.0;
  public const HARD_FLOOR = 10.0;

  private ?string $token = null;
  private float $expiresAt = 0.0;
  private float $lifetime = 0.0;
  private bool $testClockWarned = false;

  public function __construct(public readonly Exchanger $exchanger, private readonly LoggerInterface $logger)
  {
  }

  /** A token, refreshed inside the refresh margin; a failed refresh keeps a token with over 10 s left. */
  public function get(): string
  {
    $remaining = $this->remaining();
    if ($this->token !== null && $remaining >= max($this->margin(), self::HARD_FLOOR)) {
      return $this->token;
    }
    try {
      $result = $this->exchanger->exchange();
    } catch (WorkloadIdentityException $error) {
      return $this->fallback($error);
    }
    if ($result->sentAt + $result->expiresIn <= $this->now()) {
      return $this->fallback(
        WorkloadIdentityException::exchangeUnavailable('the issued token expired before it could be used')
      );
    }
    $this->token = $result->accessToken;
    $this->expiresAt = $result->sentAt + $result->expiresIn;
    $this->lifetime = $result->expiresIn;
    $this->logger->debug(
      'ElevenLabs WIF exchange succeeded: scope=' . $result->scope . ' expires_in=' . (int) $result->expiresIn
    );
    return $this->token;
  }

  /** Drops the cached token, but only if it is still the one that was rejected. */
  public function invalidate(?string $rejected): void
  {
    if ($rejected !== null && $rejected === $this->token) {
      $this->token = null;
    }
  }

  private function fallback(WorkloadIdentityException $error): string
  {
    if ($this->token !== null && $this->remaining() > self::HARD_FLOOR) {
      $this->logger->warning(
        'ElevenLabs WIF token refresh failed (' . $error->category()->value . '); using the current token'
      );
      return $this->token;
    }
    throw $error;
  }

  private function remaining(): float
  {
    return $this->token === null ? 0.0 : $this->expiresAt - $this->now();
  }

  private function now(): float
  {
    if (!$this->testClockWarned && WifClock::testClockActive()) {
      $this->testClockWarned = true;
      $this->logger->warning(
        'ElevenLabs WIF test clock active: token expiry follows ' . WifClock::TEST_CLOCK_ENV . ', not real time'
      );
    }
    return WifClock::now();
  }

  private function margin(): float
  {
    return min(self::MAX_REFRESH_MARGIN, $this->lifetime / 2);
  }
}
