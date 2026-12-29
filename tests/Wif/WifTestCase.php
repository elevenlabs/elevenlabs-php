<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use ElevenLabs\Wif\WifClock;
use ElevenLabs\Wif\WorkloadIdentityAuth;
use ElevenLabs\Wif\WorkloadIdentityException;
use PHPUnit\Framework\TestCase;

abstract class WifTestCase extends TestCase
{
  public const POOL = 'urn:elevenlabs-xi:workload_identity_federation:pool_1';
  public const RESOURCE = 'urn:elevenlabs-xi:api_key:key_1';
  /** A source token whose payload is {"iss":"https://issuer.example","aud":"pool","sub":"repo:x"}. */
  public const SOURCE_TOKEN = 'eyJhbGciOiJSUzI1NiJ9.eyJpc3MiOiJodHRwczovL2lzc3Vlci5leGFtcGxlIiwiYXVkIjoicG9vbCIsInN1YiI6InJlcG86eCJ9.c2ln';

  /** Variables to restore after the test. */
  private array $saved = [];
  protected string $dir;
  protected string $clockFile;

  protected function setUp(): void
  {
    WorkloadIdentityAuth::reset();
    WifClock::reset();
    WifClock::$monotonic = null;
    WifClock::$wall = null;
    $this->dir = sys_get_temp_dir() . '/wif-test-' . bin2hex(random_bytes(6));
    mkdir($this->dir);
    foreach (['ELEVENLABS_API_KEY', 'ELEVENLABS_WIF_CONFIG', 'ELEVENLABS_TEST_CLOCK_PATH'] as $name) {
      $this->setEnv($name, null);
    }
    $this->clockFile = $this->dir . '/clock';
    $this->setClock(1000);
    $this->setEnv('ELEVENLABS_TEST_CLOCK_PATH', $this->clockFile);
  }

  protected function tearDown(): void
  {
    foreach ($this->saved as $name => $value) {
      putenv($value === false ? $name : $name . '=' . $value);
    }
    $this->saved = [];
    WifClock::$monotonic = null;
    WifClock::$wall = null;
    WorkloadIdentityAuth::reset();
    exec('rm -rf ' . escapeshellarg($this->dir));
  }

  protected function setEnv(string $name, ?string $value): void
  {
    if (!array_key_exists($name, $this->saved)) {
      $this->saved[$name] = getenv($name);
    }
    putenv($value === null ? $name : $name . '=' . $value);
  }

  protected function setClock(float $seconds): void
  {
    file_put_contents($this->clockFile, (string) $seconds);
  }

  protected function advance(float $seconds): void
  {
    $this->setClock((float) file_get_contents($this->clockFile) + $seconds);
  }

  protected function sourceFile(string $token = self::SOURCE_TOKEN): string
  {
    $path = $this->dir . '/source-token';
    file_put_contents($path, $token);
    return $path;
  }

  /** @param callable(): mixed $fn */
  protected static function wifError(callable $fn): WorkloadIdentityException
  {
    try {
      $fn();
    } catch (WorkloadIdentityException $e) {
      return $e;
    }
    self::fail('expected a WorkloadIdentityException');
  }

  /** @return array<string, string> */
  protected static function form(string $body): array
  {
    parse_str($body, $fields);
    return $fields;
  }
}
