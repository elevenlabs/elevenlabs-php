<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

/** @internal */
final class Query
{
  /**
   * $url with each parameter in $params set (replacing an existing one of that name), RFC 3986 encoded.
   *
   * @param array<string, string> $params
   */
  public static function set(string $url, array $params): string
  {
    $fragment = '';
    $hash = strpos($url, '#');
    if ($hash !== false) {
      $fragment = substr($url, $hash);
      $url = substr($url, 0, $hash);
    }
    $kept = [];
    $question = strpos($url, '?');
    if ($question !== false) {
      $query = substr($url, $question + 1);
      $url = substr($url, 0, $question);
      foreach ($query === '' ? [] : explode('&', $query) as $pair) {
        $name = rawurldecode(str_replace('+', ' ', explode('=', $pair, 2)[0]));
        if (!array_key_exists($name, $params)) {
          $kept[] = $pair;
        }
      }
    }
    foreach ($params as $name => $value) {
      $kept[] = rawurlencode($name) . '=' . rawurlencode($value);
    }
    return $url . '?' . implode('&', $kept) . $fragment;
  }
}
