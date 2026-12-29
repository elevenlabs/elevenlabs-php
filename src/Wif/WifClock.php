<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/**
 * @internal Seconds on the WIF clock, or the test clock file when ELEVENLABS_TEST_CLOCK_PATH is set. Time since a
 * baseline is the larger of the monotonic and wall-clock times since it: the monotonic clock stops while the host
 * is suspended, and the wall clock can be set back, so either alone could make a token look younger.
 */
final class WifClock
{
  public const TEST_CLOCK_ENV = 'ELEVENLABS_TEST_CLOCK_PATH';
  /** The clocks may disagree by this much before the baseline moves: a suspend, or the wall clock was set. */
  public const RESYNC_SECONDS = 1.0;

  /** @var ?\Closure(): float Monotonic seconds; tests replace it. */
  public static ?\Closure $monotonic = null;
  /** @var ?\Closure(): float Wall-clock seconds; tests replace it. */
  public static ?\Closure $wall = null;

  private static bool $started = false;
  private static float $baseMonotonic = 0.0;
  private static float $baseWall = 0.0;
  private static float $baseValue = 0.0;
  private static float $lastValue = 0.0;

  public static function testClockActive(): bool
  {
    return Env::get(self::TEST_CLOCK_ENV) !== null;
  }

  public static function now(): float
  {
    $path = Env::get(self::TEST_CLOCK_ENV);
    if ($path === null) {
      return self::suspendAwareNow();
    }
    $text = @file_get_contents($path);
    if ($text === false) {
      throw WorkloadIdentityException::configInvalid('test clock ' . $path . ' is unreadable (' . Files::reason($path) . ')');
    }
    $text = trim($text);
    if (!is_numeric($text) || !is_finite((float) $text)) {
      throw WorkloadIdentityException::configInvalid('test clock ' . $path . ' is not a number');
    }
    return (float) $text;
  }

  public static function suspendAwareNow(): float
  {
    $monotonic = self::$monotonic !== null ? (self::$monotonic)() : hrtime(true) / 1e9;
    $wall = self::$wall !== null ? (self::$wall)() : microtime(true);
    if (!self::$started) {
      self::$started = true;
      self::$baseMonotonic = $monotonic;
      self::$baseWall = $wall;
      self::$baseValue = $monotonic;
      self::$lastValue = $monotonic;
      return $monotonic;
    }
    $sinceMonotonic = $monotonic - self::$baseMonotonic;
    $sinceWall = $wall - self::$baseWall;
    $value = max(self::$baseValue + max($sinceMonotonic, $sinceWall, 0.0), self::$lastValue);
    if (abs($sinceWall - $sinceMonotonic) > self::RESYNC_SECONDS) {
      self::$baseMonotonic = $monotonic;
      self::$baseWall = $wall;
      self::$baseValue = $value;
    }
    self::$lastValue = $value;
    return $value;
  }

  /** Forgets the last reading; tests only. */
  public static function reset(): void
  {
    self::$started = false;
  }
}
