<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal Environment lookups for WIF; tests replace $lookup. */
final class Env
{
  /** @var ?\Closure(string): (string|false|null) */
  public static ?\Closure $lookup = null;

  /** The variable's value, or null when it is unset or empty. */
  public static function get(string $name): ?string
  {
    $value = self::$lookup !== null ? (self::$lookup)($name) : getenv($name);
    return is_string($value) && $value !== '' ? $value : null;
  }

  public static function getOr(string $name, ?string $fallback): ?string
  {
    return self::get($name) ?? $fallback;
  }
}
