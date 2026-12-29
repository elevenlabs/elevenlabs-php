<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

/** A php -S server on loopback that answers from a plan and logs what it received. */
final class LoopbackServer
{
  /** @var resource */
  private $process;
  public readonly string $url;
  private readonly string $plan;
  private readonly string $log;

  public function __construct()
  {
    $dir = sys_get_temp_dir() . '/wif-loopback-' . bin2hex(random_bytes(6));
    mkdir($dir);
    $this->plan = $dir . '/plan.json';
    $this->log = $dir . '/log.jsonl';
    file_put_contents($this->plan, '{}');
    touch($this->log);
    $socket = stream_socket_server('tcp://127.0.0.1:0');
    $port = (int) substr(strrchr(stream_socket_get_name($socket, false), ':'), 1);
    fclose($socket);
    $this->url = 'http://127.0.0.1:' . $port;
    $env = getenv() + ['WIF_ROUTER_PLAN' => $this->plan, 'WIF_ROUTER_LOG' => $this->log, 'PHP_CLI_SERVER_WORKERS' => '4'];
    $env['WIF_ROUTER_PLAN'] = $this->plan;
    $env['WIF_ROUTER_LOG'] = $this->log;
    $this->process = proc_open(
      [PHP_BINARY, '-S', '127.0.0.1:' . $port, __DIR__ . '/router.php'],
      [0 => ['pipe', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
      $pipes,
      null,
      $env
    );
    for ($i = 0; $i < 100; $i++) {
      $probe = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.1);
      if ($probe !== false) {
        fclose($probe);
        return;
      }
      usleep(50_000);
    }
    throw new \RuntimeException('loopback server did not start');
  }

  /** @param array<string, array{status?: int, body?: string, headers?: array<string, string>, repeat?: int, stall?: int}> $plan */
  public function answer(array $plan): void
  {
    file_put_contents($this->plan, json_encode($plan));
    file_put_contents($this->log, '');
  }

  /** @return list<array{method: string, uri: string, headers: array<string, string>, body: string}> */
  public function requests(): array
  {
    $lines = array_filter(explode("\n", (string) file_get_contents($this->log)));
    return array_values(array_map(static fn($l) => json_decode($l, true), $lines));
  }

  public function stop(): void
  {
    // php -S forks its workers; ending the parent alone leaves them running.
    $pid = proc_get_status($this->process)['pid'];
    exec('pkill -TERM -P ' . (int) $pid);
    proc_terminate($this->process);
    proc_close($this->process);
  }
}
