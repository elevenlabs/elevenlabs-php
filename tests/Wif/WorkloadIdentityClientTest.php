<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use ElevenLabs\Core\WebSocket\WebSocketFrame;
use ElevenLabs\ElevenLabs;
use ElevenLabs\Environments;
use ElevenLabs\Exceptions\ElevenlabsApiException;
use ElevenLabs\SpeechToText\Requests\V1SpeechToTextRealtimeRequest;
use ElevenLabs\Wif\TokenSources;
use ElevenLabs\Wif\WorkloadIdentityCredentials;
use ElevenLabs\Wif\WorkloadIdentityErrorCategory as Category;
use ElevenLabs\Wif\WorkloadIdentityException;
use Nyholm\Psr7\Response;

final class WorkloadIdentityClientTest extends WifTestCase
{
  private FakeApi $api;
  private RecordingLogger $logger;
  /** @var list<array{url: string, headers: array<string, string>}> */
  private array $handshakes = [];
  /** @var list<list<WebSocketFrame>> Frames for each next socket. */
  private array $socketFrames = [];

  protected function setUp(): void
  {
    parent::setUp();
    $this->api = new FakeApi();
    $this->logger = new RecordingLogger();
  }

  private function credentials(?string $scope = null): WorkloadIdentityCredentials
  {
    return new WorkloadIdentityCredentials(self::POOL, self::RESOURCE, TokenSources::file($this->sourceFile()), $scope);
  }

  private function client(?WorkloadIdentityCredentials $credentials = null, array $options = [], ?string $apiKey = null): ElevenLabs
  {
    return new ElevenLabs($apiKey, $options + [
      'baseUrl' => 'https://api.example.test',
      'client' => $this->api,
      'logger' => $this->logger,
      'maxRetries' => 0,
      'workloadIdentity' => $credentials ?? $this->credentials(),
      'websocketClient' => function (string $url, array $headers): FakeSocket {
        $this->handshakes[] = ['url' => $url, 'headers' => $headers];
        return new FakeSocket(array_shift($this->socketFrames) ?? []);
      },
    ]);
  }

  private static function realtime(ElevenLabs $client, ?array $options = null): void
  {
    $socket = $client->speechToText->realtime(new V1SpeechToTextRealtimeRequest(['modelId' => 'scribe_v2_realtime']), $options);
    foreach ($socket as $_) {
    }
  }

  public function testRequestsCarryTheBearerTokenAndNoApiKey(): void
  {
    $this->setEnv('ELEVENLABS_API_KEY', 'env-key');
    $this->client()->models->list();
    $call = $this->api->apiCalls()[0];
    $this->assertSame('Bearer tok-1', $call['headers']['authorization']);
    $this->assertArrayNotHasKey('xi-api-key', $call['headers']);
  }

  public function testTheExchangeSendsTheSpecForm(): void
  {
    $this->client($this->credentials('text_to_speech speech_to_text'))->models->list();
    $exchange = $this->api->exchanges()[0];
    $this->assertSame('https://api.example.test/v1/oidc/token', $exchange['url']);
    $this->assertSame([
      'grant_type' => 'urn:ietf:params:oauth:grant-type:token-exchange',
      'subject_token' => self::SOURCE_TOKEN,
      'subject_token_type' => 'urn:ietf:params:oauth:token-type:jwt',
      'audience' => self::POOL,
      'resource' => self::RESOURCE,
      'scope' => 'text_to_speech speech_to_text',
    ], self::form($exchange['body']));
    $this->assertArrayNotHasKey('authorization', $exchange['headers']);
    $this->assertArrayNotHasKey('xi-api-key', $exchange['headers']);
  }

  public function testTheTokenIsReusedUntilTheRefreshMargin(): void
  {
    $client = $this->client();
    $client->models->list();
    $this->advance(3600 - 301);
    $client->models->list();
    $this->assertCount(1, $this->api->exchanges());
    $this->advance(2);
    $client->models->list();
    $this->assertCount(2, $this->api->exchanges());
    $this->assertSame('Bearer tok-2', $this->api->apiCalls()[2]['headers']['authorization']);
  }

  public function testAFailedRefreshKeepsATokenWithTimeLeft(): void
  {
    $client = $this->client();
    $client->models->list();
    $this->advance(3600 - 100);
    $this->api->exchangeAnswers = [FakeApi::json(404, [])];
    $client->models->list();
    $this->assertSame('Bearer tok-1', $this->api->apiCalls()[1]['headers']['authorization']);
    $this->assertStringContainsString('ElevenLabs WIF token refresh failed (exchange_unavailable); using the current token', $this->logger->text());
  }

  public function testAFailedRefreshNearExpiryFails(): void
  {
    $client = $this->client();
    $client->models->list();
    $this->advance(3600 - 5);
    $this->api->exchangeAnswers = [FakeApi::json(404, [])];
    $e = self::wifError(fn() => $client->models->list());
    $this->assertSame(Category::ExchangeUnavailable, $e->category());
    $this->assertSame('ElevenLabs WIF exchange_unavailable: HTTP 404', $e->getMessage());
  }

  public function testAnInvalidWifToken401RetriesOnceWithAFreshToken(): void
  {
    $this->api->apiAnswers = [FakeApi::json(401, ['detail' => ['status' => 'invalid_wif_token']])];
    $this->client()->models->list();
    $calls = $this->api->apiCalls();
    $this->assertCount(2, $calls);
    $this->assertSame('Bearer tok-1', $calls[0]['headers']['authorization']);
    $this->assertSame('Bearer tok-2', $calls[1]['headers']['authorization']);
  }

  public function testTheNextRequestDoesNotResendARejectedFreshToken(): void
  {
    $rejected = FakeApi::json(401, ['detail' => ['status' => 'invalid_wif_token']]);
    $this->api->apiAnswers = [$rejected, FakeApi::json(401, ['detail' => ['status' => 'invalid_wif_token']])];
    $client = $this->client();
    $e = self::wifError(fn() => $client->models->list());
    $this->assertSame(Category::TokenRejected, $e->category());
    $this->assertSame('ElevenLabs WIF token_rejected: the API rejected a fresh token', $e->getMessage());
    $client->models->list();
    $this->assertCount(3, $this->api->exchanges());
    $this->assertSame('Bearer tok-3', $this->api->apiCalls()[2]['headers']['authorization']);
  }

  public function testAnOther401IsTheApisAnswer(): void
  {
    $this->api->apiAnswers = [FakeApi::json(401, ['detail' => ['status' => 'invalid_api_key']])];
    try {
      $this->client()->models->list();
      $this->fail('expected an API error');
    } catch (ElevenlabsApiException $e) {
      $this->assertSame(401, $e->getCode());
    }
    $this->assertCount(1, $this->api->apiCalls());
    $this->assertCount(1, $this->api->exchanges());
  }

  public function testAPerCallBaseUrlOnAnotherOriginGetsNoCredential(): void
  {
    $this->setEnv('ELEVENLABS_API_KEY', 'env-key');
    $this->client()->models->list(['baseUrl' => 'https://elsewhere.example.test']);
    $call = $this->api->apiCalls()[0];
    $this->assertStringStartsWith('https://elsewhere.example.test/', $call['url']);
    $this->assertArrayNotHasKey('authorization', $call['headers']);
    $this->assertArrayNotHasKey('xi-api-key', $call['headers']);
    $this->assertCount(0, $this->api->exchanges());
  }

  public function testSetBaseUrlToAnotherEnvironmentKeepsTheToken(): void
  {
    $client = $this->client(options: ['baseUrl' => Environments::Production]);
    $client->models->list();
    $client->setBaseUrl(Environments::ProductionUs->value);
    $client->models->list();
    self::realtime($client);
    $exchanges = $this->api->exchanges();
    $this->assertCount(2, $exchanges);
    $this->assertSame('https://api.us.elevenlabs.io/v1/oidc/token', $exchanges[1]['url']);
    $call = $this->api->apiCalls()[1];
    $this->assertStringStartsWith('https://api.us.elevenlabs.io/', $call['url']);
    $this->assertSame('Bearer tok-2', $call['headers']['authorization']);
    $this->assertSame('Bearer tok-2', $this->handshakes[0]['headers']['Authorization']);
  }

  public function testSetBaseUrlToACustomHostGetsNoCredential(): void
  {
    $client = $this->client();
    $client->setBaseUrl('https://proxy.example.test');
    $client->models->list();
    $call = $this->api->apiCalls()[0];
    $this->assertArrayNotHasKey('authorization', $call['headers']);
    $this->assertArrayNotHasKey('xi-api-key', $call['headers']);
    $this->assertCount(0, $this->api->exchanges());
  }

  public function testAPlainHttpBaseUrlOffLoopbackIsConfigInvalid(): void
  {
    $e = self::wifError(fn() => $this->client(options: ['baseUrl' => 'http://api.example.test']));
    $this->assertSame('ElevenLabs WIF config_invalid: the client base URL must be https (plain http only on loopback)', $e->getMessage());
    $this->client(options: ['baseUrl' => 'http://127.0.0.1:9'])->models->list();
    $this->assertSame('Bearer tok-1', $this->api->apiCalls()[0]['headers']['authorization']);
  }

  public function testAnApiKeyAndWorkloadIdentityTogetherAreConfigInvalid(): void
  {
    $e = self::wifError(fn() => $this->client(apiKey: 'my-key'));
    $this->assertSame(Category::ConfigInvalid, $e->category());
    $this->assertSame('ElevenLabs WIF config_invalid: pass either an API key or workload identity credentials, not both', $e->getMessage());
    $this->assertCount(0, $this->api->requests);
  }

  public function testTheEnvApiKeyDoesNotCountAsPassedNextToWorkloadIdentity(): void
  {
    $this->setEnv('ELEVENLABS_API_KEY', 'env-key');
    $this->client()->models->list();
    $this->assertSame('Bearer tok-1', $this->api->apiCalls()[0]['headers']['authorization']);
  }

  public function testTheApiKeyEnvWinsOverTheWifConfigEnv(): void
  {
    $this->setEnv('ELEVENLABS_API_KEY', 'env-key');
    $this->setEnv('ELEVENLABS_WIF_CONFIG', $this->writeConfig());
    $client = new ElevenLabs(null, ['baseUrl' => 'https://api.example.test', 'client' => $this->api, 'logger' => $this->logger]);
    $client->models->list();
    $this->assertSame('env-key', $this->api->apiCalls()[0]['headers']['xi-api-key']);
    $this->assertCount(0, $this->api->exchanges());
    $this->assertStringContainsString('ELEVENLABS_API_KEY is set, so ELEVENLABS_WIF_CONFIG is ignored', $this->logger->text());
  }

  public function testTheWifConfigEnvIsUsedWhenNothingElseIs(): void
  {
    $config = $this->writeConfig();
    $this->setEnv('ELEVENLABS_WIF_CONFIG', $config);
    $client = new ElevenLabs(null, ['baseUrl' => 'https://api.example.test', 'client' => $this->api, 'logger' => $this->logger, 'websocketClient' => fn() => new FakeSocket()]);
    $client->models->list();
    self::realtime($client);
    $this->assertSame('Bearer tok-1', $this->api->apiCalls()[0]['headers']['authorization']);
    $this->assertCount(1, $this->api->exchanges(), 'HTTP and WebSocket share one token');
    $this->assertStringContainsString('ElevenLabs credentials: WIF config ' . $config . ' (pool ' . self::POOL . ')', $this->logger->text());
  }

  public function testAnApiKeyArgumentIsUsedAsIs(): void
  {
    $client = new ElevenLabs('my-key', ['baseUrl' => 'https://api.example.test', 'client' => $this->api, 'logger' => $this->logger]);
    $client->models->list();
    $this->assertSame('my-key', $this->api->apiCalls()[0]['headers']['xi-api-key']);
    $this->assertStringContainsString('ElevenLabs credentials: argument', $this->logger->text());
  }

  public function testARequestFailureIsThrownUnwrapped(): void
  {
    $this->api->exchangeAnswers = [FakeApi::json(400, ['error' => 'invalid_grant', 'error_description' => 'bad ' . self::SOURCE_TOKEN])];
    try {
      $this->client()->models->list();
      $this->fail('expected a failure');
    } catch (\Throwable $e) {
      $this->assertInstanceOf(WorkloadIdentityException::class, $e);
      $this->assertSame(Category::ExchangeRejected, $e->category());
      $this->assertSame('invalid_grant', $e->oauthError());
      $this->assertSame('bad [redacted]', $e->oauthErrorDescription());
      $this->assertSame(
        'ElevenLabs WIF token exchange rejected (invalid_grant): bad [redacted] Source token: iss=https://issuer.example aud=pool sub=repo:x',
        $e->getMessage()
      );
    }
  }

  public function testATokenThatExpiresInFlightIsExchangeUnavailable(): void
  {
    $this->api->exchangeAnswers = [function () {
      $this->advance(120);
      return FakeApi::token('short', 60);
    }];
    $e = self::wifError(fn() => $this->client()->models->list());
    $this->assertSame('ElevenLabs WIF exchange_unavailable: the issued token expired before it could be used', $e->getMessage());
    $this->assertCount(1, $this->api->exchanges());
  }

  public function testWebSocketHandshakesCarryTheTokenAndNoApiKey(): void
  {
    $this->setEnv('ELEVENLABS_API_KEY', 'env-key');
    self::realtime($this->client());
    $headers = $this->handshakes[0]['headers'];
    $this->assertStringStartsWith('wss://api.example.test/v1/speech-to-text/realtime', $this->handshakes[0]['url']);
    $this->assertSame('Bearer tok-1', $headers['Authorization']);
    $this->assertArrayNotHasKey('xi-api-key', array_change_key_case($headers));
  }

  public function testAnAuthErrorDropsTheHandshakesToken(): void
  {
    $client = $this->client();
    $this->socketFrames = [[new WebSocketFrame('{"message_type":"auth_error","error":"expired"}')]];
    self::realtime($client);
    self::realtime($client);
    $this->assertSame('Bearer tok-2', $this->handshakes[1]['headers']['Authorization']);
  }

  public function testAnOrdinaryMessageKeepsTheToken(): void
  {
    $client = $this->client();
    $this->socketFrames = [[new WebSocketFrame('{"message_type":"session_started"}'), new WebSocketFrame('{"message_type":"partial_transcript","text":"auth_error"}')]];
    self::realtime($client);
    self::realtime($client);
    $this->assertSame('Bearer tok-1', $this->handshakes[1]['headers']['Authorization']);
  }

  public function testACallersAuthorizationIsKeptWithoutAnExchange(): void
  {
    self::realtime($this->client(), ['headers' => ['Authorization' => 'Bearer mine']]);
    $this->assertSame('Bearer mine', $this->handshakes[0]['headers']['Authorization']);
    $this->assertCount(0, $this->api->exchanges());
  }

  public function testAnEmptyAuthorizationSendsNoCredentialAndMakesNoExchange(): void
  {
    self::realtime($this->client(), ['headers' => ['Authorization' => '']]);
    $this->assertArrayNotHasKey('authorization', array_change_key_case($this->handshakes[0]['headers']));
    $this->assertCount(0, $this->api->exchanges());
  }

  public function testHttpAndWebSocketShareOneToken(): void
  {
    $client = $this->client();
    $client->models->list();
    self::realtime($client);
    $this->assertCount(1, $this->api->exchanges());
    $this->assertSame('Bearer tok-1', $this->handshakes[0]['headers']['Authorization']);
  }

  public function testWithoutALoggerHttpAndWebSocketStillShareOneToken(): void
  {
    $client = $this->client(options: ['logger' => null]);
    $client->models->list();
    self::realtime($client);
    self::realtime($client);
    $this->assertCount(1, $this->api->exchanges());
    $this->assertSame('Bearer tok-1', $this->handshakes[1]['headers']['Authorization']);
  }

  public function testClientsMadePerJobDoNotPileUp(): void
  {
    $credentials = $this->credentials();
    $released = [];
    for ($i = 0; $i < 20; $i++) {
      $api = new FakeApi();
      $logger = new RecordingLogger();
      $client = new ElevenLabs(null, ['baseUrl' => 'https://api.example.test', 'client' => $api, 'logger' => $logger, 'workloadIdentity' => $credentials]);
      $client->models->list();
      $released[] = \WeakReference::create($api);
      $released[] = \WeakReference::create($logger);
      unset($api, $logger, $client);
    }
    gc_collect_cycles();
    $this->assertSame([], array_filter($released, static fn(\WeakReference $r) => $r->get() !== null), 'a cache holds dropped clients\' HTTP clients or loggers');
    $client = $this->client($credentials);
    $client->models->list();
    $bindings = (new \ReflectionProperty($credentials, 'bindings'))->getValue($credentials);
    $this->assertCount(1, $bindings);
  }

  public function testDroppedCredentialsAndClientsAreCollected(): void
  {
    $credentials = $this->credentials();
    $client = $this->client($credentials);
    $client->models->list();
    self::realtime($client);
    $ref = \WeakReference::create($credentials);
    unset($credentials, $client);
    gc_collect_cycles();
    $this->assertNull($ref->get());
  }

  public function testClientsWorkWithoutPsrLog(): void
  {
    $command = [PHP_BINARY, __DIR__ . '/no-psr-log.php', $this->sourceFile()];
    exec(implode(' ', array_map('escapeshellarg', $command)) . ' 2>&1', $output, $status);
    $this->assertSame(0, $status, implode("\n", $output));
    $this->assertSame(['1 2'], $output);
  }

  private function writeConfig(): string
  {
    $path = $this->dir . '/wif.json';
    $this->sourceFile();
    file_put_contents($path, json_encode([
      'type' => 'elevenlabs_workload_identity_federation',
      'version' => 1,
      'pool' => self::POOL,
      'resource' => self::RESOURCE,
      'token_source' => ['type' => 'file', 'path' => 'source-token'],
    ]));
    return $path;
  }
}
