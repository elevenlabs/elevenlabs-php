<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use ElevenLabs\ElevenLabs;
use ElevenLabs\Exceptions\ElevenlabsApiException;
use ElevenLabs\SpeechToText\Requests\V1SpeechToTextRealtimeRequest;
use ElevenLabs\Wif\WorkloadIdentityCredentials;
use ElevenLabs\Wif\WorkloadIdentityException;

/**
 * Runs the shared WIF conformance scenarios against the real client. Needs the conformance repo (WIF_CONFORMANCE_DIR,
 * default ~/elevenlabs/wif-conformance) and Go, or WIF_CONFORMANCE_URL pointing at a running fake server; skipped
 * otherwise. PHP has no threads, so a step's parallel calls run one after another.
 */
final class ConformanceTest extends WifTestCase
{
  /** @var ?resource */
  private static $process = null;
  private static ?string $serverUrl = null;
  /** @var array<int, resource> Kept open while the server runs. */
  private static array $pipes = [];
  /** @var list<string> */
  private array $messages = [];

  public static function tearDownAfterClass(): void
  {
    if (self::$process !== null) {
      proc_terminate(self::$process);
      proc_close(self::$process);
      self::$process = null;
    }
  }

  private static function conformanceDir(): string
  {
    $configured = getenv('WIF_CONFORMANCE_DIR');
    if (is_string($configured) && $configured !== '') {
      return $configured;
    }
    foreach ([__DIR__ . '/../../../../wif-conformance', __DIR__ . '/../../../wif-conformance', getenv('HOME') . '/elevenlabs/wif-conformance'] as $candidate) {
      if (is_file($candidate . '/go.mod')) {
        return (string) realpath($candidate);
      }
    }
    return __DIR__ . '/../../../../wif-conformance';
  }

  /** @return array<string, array{0: string}> */
  public static function scenarios(): array
  {
    $paths = glob(self::conformanceDir() . '/scenarios/*.json') ?: [];
    sort($paths);
    $out = [];
    foreach ($paths as $path) {
      $out[basename($path, '.json')] = [$path];
    }
    return $out ?: ['none' => ['']];
  }

  private function serverUrl(): string
  {
    if (self::$serverUrl !== null) {
      return self::$serverUrl;
    }
    $url = getenv('WIF_CONFORMANCE_URL');
    if (is_string($url) && $url !== '') {
      return self::$serverUrl = $url;
    }
    $dir = self::conformanceDir();
    $binary = sys_get_temp_dir() . '/wif-fake-server-' . getmypid();
    exec('cd ' . escapeshellarg($dir) . ' && go build -o ' . escapeshellarg($binary) . ' ./cmd/wif-fake-server 2>&1', $output, $status);
    if ($status === 127) {
      $this->markTestSkipped('go is not installed');
    }
    $this->assertSame(0, $status, "building the fake server:\n" . implode("\n", $output));
    self::$process = proc_open([$binary], [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => STDERR], self::$pipes);
    $line = (string) fgets(self::$pipes[1]);
    $listening = json_decode($line, true)['listening'] ?? null;
    if (!is_string($listening)) {
      $this->fail('fake server printed ' . $line);
    }
    return self::$serverUrl = $listening;
  }

  /** @dataProvider scenarios */
  public function testScenario(string $path): void
  {
    if ($path === '') {
      $this->markTestSkipped('conformance repo not found at ' . self::conformanceDir());
    }
    $serverUrl = $this->serverUrl();
    $scenario = json_decode((string) file_get_contents($path), true);
    $driver = $scenario['driver'] ?? [];
    $serverHalf = $scenario;
    unset($serverHalf['driver']);
    $setup = $this->post($serverUrl . '/_control/reset', $serverHalf);
    foreach (($setup['env'] ?? []) + ($driver['env'] ?? []) as $name => $value) {
      $this->setEnv($name, (string) $value);
    }
    $configPath = $this->dir . '/wif.json';
    file_put_contents($configPath, json_encode($this->config($scenario, (string) ($setup['source_token'] ?? ''))));
    $envConfig = (bool) ($driver['env_config'] ?? false);
    if ($envConfig) {
      $this->setEnv('ELEVENLABS_WIF_CONFIG', $configPath);
    }
    $logger = new RecordingLogger();
    $options = ['baseUrl' => $setup['base_url'], 'logger' => $logger];
    $apiKey = null;
    if (($driver['client'] ?? null) === 'api_key_arg') {
      $apiKey = (string) $driver['api_key'];
    } elseif (!$envConfig) {
      // With env_config and no explicit client, the client must find ELEVENLABS_WIF_CONFIG on its own.
      $options['workloadIdentity'] = WorkloadIdentityCredentials::fromFile($configPath);
    }
    $now = 1000.0;
    $client = new ElevenLabs($apiKey, $options);
    foreach ($driver['steps'] ?? [] as $step) {
      $expected = $step['expect'] ?? 'ok';
      $expected = is_string($expected) ? $expected : json_encode($expected);
      if (isset($step['advance_clock'])) {
        $now += (float) $step['advance_clock'];
        $this->setClock($now);
      } elseif (isset($step['websocket'])) {
        $this->assertSame('/v1/speech-to-text/realtime', $step['websocket']);
        $this->assertSame($expected, $this->openWebSocket($client), 'websocket');
      } else {
        $this->assertSame('GET /v1/user', $step['call']);
        for ($i = 0; $i < max((int) ($step['parallel'] ?? 1), 1); $i++) {
          $this->assertSame($expected, $this->callUser($client), 'call ' . $i);
        }
      }
    }
    $this->checkReport($serverUrl, $logger);
  }

  private function config(array $scenario, string $sourceToken): array
  {
    $kind = $scenario['source']['type'] ?? '';
    if ($kind === 'static') {
      file_put_contents($this->dir . '/source-token', $sourceToken);
      $tokenSource = ['type' => 'file', 'path' => 'source-token'];
    } else {
      $tokenSource = ['type' => $kind === 'github' ? 'github_actions' : $kind];
      if (($scenario['source']['audience'] ?? '') !== '') {
        $tokenSource['audience'] = $scenario['source']['audience'];
      }
    }
    $config = [
      'type' => 'elevenlabs_workload_identity_federation',
      'version' => 1,
      'pool' => $scenario['pool'] ?? '',
      'resource' => $scenario['resource'] ?? '',
      'token_source' => $tokenSource,
    ];
    if (($scenario['scope'] ?? '') !== '') {
      $config['scope'] = $scenario['scope'];
    }
    return $config;
  }

  /** The generated endpoint; it can't parse the fake API's body, which still means HTTP succeeded. */
  private function callUser(ElevenLabs $client): string
  {
    try {
      $client->user->get(options: ['maxRetries' => 0]);
      return 'ok';
    } catch (\Throwable $e) {
      return $this->classify($e);
    }
  }

  private function classify(\Throwable $e): string
  {
    $wif = WorkloadIdentityException::find($e);
    if ($wif !== null) {
      $this->messages[] = $wif->getMessage();
      $this->messages[] = $e->getMessage();
      return $wif->category()->value;
    }
    for ($t = $e; $t !== null; $t = $t->getPrevious()) {
      if ($t instanceof ElevenlabsApiException) {
        $this->messages[] = $t->getMessage();
        return (string) $t->getCode();
      }
      if ($t instanceof \JsonException || $t instanceof \TypeError) {
        return 'ok';
      }
    }
    $this->messages[] = $e->getMessage();
    return 'error: ' . get_class($e) . ': ' . $e->getMessage();
  }

  /** Opens a socket through the SDK's own connect path and closes it right after the handshake. */
  private function openWebSocket(ElevenLabs $client): string
  {
    try {
      $client->speechToText->realtime(new V1SpeechToTextRealtimeRequest(['modelId' => 'scribe_v2_realtime']), ['timeout' => 30])->close();
      return 'ok';
    } catch (\Throwable $e) {
      return $this->classify($e);
    }
  }

  private function checkReport(string $serverUrl, RecordingLogger $logger): void
  {
    $report = json_decode((string) file_get_contents($serverUrl . '/_control/report'), true);
    if (!($report['passed'] ?? false)) {
      $this->fail("conformance failures:\n" . implode("\n", $report['failures'] ?? []));
    }
    $visible = $logger->text() . "\n" . implode("\n", $this->messages);
    $leaked = 0;
    foreach ($report['secrets'] ?? [] as $secret) {
      if ($secret !== '' && str_contains($visible, $secret)) {
        $leaked++;
      }
    }
    // Report a count only: the failure message must not repeat the leaked values.
    $this->assertSame(0, $leaked, $leaked . ' credential(s) leaked into logs or errors');
  }

  private function post(string $url, array $body): array
  {
    $context = stream_context_create(['http' => [
      'method' => 'POST',
      'header' => "Content-Type: application/json\r\n",
      'content' => json_encode($body),
      'ignore_errors' => true,
    ]]);
    $answer = file_get_contents($url, false, $context);
    $this->assertStringContainsString(' 200', $http_response_header[0] ?? '', 'reset: ' . $answer);
    return json_decode((string) $answer, true);
  }
}
