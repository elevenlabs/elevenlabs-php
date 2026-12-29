<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use ElevenLabs\Core\Client\HttpClientBuilder;
use ElevenLabs\Wif\AuthErrorWatcher;
use ElevenLabs\Wif\AwsSource;
use ElevenLabs\Wif\Exchanger;
use ElevenLabs\Wif\GcpSource;
use ElevenLabs\Wif\ExchangeTransport;
use ElevenLabs\Wif\SourceHttp;
use ElevenLabs\Wif\TokenSources;
use ElevenLabs\Wif\WifClock;
use ElevenLabs\Wif\WorkloadIdentityAuth;
use ElevenLabs\Wif\WorkloadIdentityCredentials;
use ElevenLabs\Wif\WorkloadIdentityErrorCategory as Category;
use ElevenLabs\Wif\WorkloadIdentityHttpClient;
use Nyholm\Psr7\Request;
use Nyholm\Psr7\Stream;

final class WorkloadIdentityInternalTest extends WifTestCase
{
  private static LoopbackServer $server;

  public static function setUpBeforeClass(): void
  {
    self::$server = new LoopbackServer();
  }

  public static function tearDownAfterClass(): void
  {
    self::$server->stop();
  }

  private static function config(array $fields, array $source = ['type' => 'file', 'path' => 'token']): string
  {
    return json_encode($fields + [
      'type' => 'elevenlabs_workload_identity_federation',
      'version' => 1,
      'pool' => self::POOL,
      'resource' => self::RESOURCE,
      'token_source' => $source,
    ]);
  }

  private static function configError(string $config): string
  {
    return self::wifError(fn() => WorkloadIdentityCredentials::fromConfig($config, '/base'))->getMessage();
  }

  // --- config ---

  public function testConfigRules(): void
  {
    $p = 'ElevenLabs WIF config_invalid: ';
    $this->assertSame($p . 'the config is not valid JSON', self::configError('{'));
    $this->assertSame($p . 'the config must be a JSON object', self::configError('[]'));
    $this->assertSame($p . 'unknown field config.extra', self::configError(self::config(['extra' => 1, 'more' => 2])));
    $this->assertSame($p . 'type must be elevenlabs_workload_identity_federation', self::configError(self::config(['type' => 'x'])));
    $this->assertSame($p . 'version must be 1', self::configError(self::config(['version' => '1'])));
    $this->assertSame($p . 'pool must start with urn:elevenlabs-xi:workload_identity_federation:', self::configError(self::config(['pool' => 'urn:elevenlabs-xi:workload_identity_federation:'])));
    $this->assertSame($p . 'resource must start with urn:elevenlabs-xi:api_key:', self::configError(self::config(['resource' => 'key'])));
    $this->assertSame($p . 'scope must be a non-empty string', self::configError(self::config(['scope' => ''])));
    $this->assertSame($p . 'token_source.type must be one of aws, azure, env, file, gcp, github_actions', self::configError(self::config([], ['type' => 'oidc'])));
    $this->assertSame($p . 'unknown field token_source.audience', self::configError(self::config([], ['type' => 'file', 'path' => 't', 'audience' => 'a'])));
    $this->assertSame($p . 'token_source.json_field is required', self::configError(self::config([], ['type' => 'file', 'path' => 't', 'format' => 'json'])));
    $this->assertSame($p . 'token_source.format must be text or json', self::configError(self::config([], ['type' => 'file', 'path' => 't', 'format' => 'yaml'])));
    $this->assertSame($p . 'token_source.name is required', self::configError(self::config([], ['type' => 'env'])));
  }

  public function testARelativeFilePathIsResolvedAgainstTheConfigsDirectory(): void
  {
    file_put_contents($this->dir . '/token', '{"jwt":"' . self::SOURCE_TOKEN . '"}');
    file_put_contents($this->dir . '/wif.json', self::config(['scope' => 'a b'], ['type' => 'file', 'path' => 'token', 'format' => 'json', 'json_field' => 'jwt']));
    $credentials = WorkloadIdentityCredentials::fromFile($this->dir . '/wif.json');
    $this->assertSame(self::SOURCE_TOKEN, $credentials->tokenSource->token());
    $this->assertSame('a b', $credentials->scope);
    $this->assertSame('WIF config ' . $this->dir . '/wif.json', $credentials->origin);
    $e = self::wifError(fn() => WorkloadIdentityCredentials::fromFile($this->dir . '/missing.json'));
    $this->assertSame('ElevenLabs WIF config_invalid: cannot read ' . $this->dir . '/missing.json: no such file or directory', $e->getMessage());
  }

  public function testABuiltInSourceWithoutAnAudienceGetsThePool(): void
  {
    $source = TokenSources::gcp();
    $bound = (new WorkloadIdentityCredentials(self::POOL, self::RESOURCE, $source))->tokenSource;
    $this->assertInstanceOf(GcpSource::class, $source);
    $this->assertInstanceOf(GcpSource::class, $bound);
    $this->assertSame(self::POOL, $bound->audience);
    $this->assertNull($source->audience, 'the caller\'s source is left alone');
    $fromConfig = WorkloadIdentityCredentials::fromConfig(self::config([], ['type' => 'aws']))->tokenSource;
    $this->assertInstanceOf(AwsSource::class, $fromConfig);
    $this->assertSame(self::POOL, $fromConfig->audience);
  }

  // --- source token checks ---

  public function testSourceTokensMustBeOneCompactJws(): void
  {
    $this->assertSame(self::SOURCE_TOKEN, SourceHttp::checkJws('x', "  " . self::SOURCE_TOKEN . "\n"));
    foreach (['a.b', 'a.b.c.d', 'a..c', 'a.b+.c', 'a.b.c' . str_repeat('x', 16 * 1024)] as $bad) {
      $e = self::wifError(fn() => SourceHttp::checkJws('file source', $bad));
      $this->assertSame(Category::SourceTokenUnavailable, $e->category());
      $this->assertStringNotContainsString($bad, $e->getMessage());
    }
  }

  public function testFileSourceFailures(): void
  {
    $this->assertSame('ElevenLabs WIF source_token_unavailable: file source /nope: no such file or directory', self::wifError(fn() => TokenSources::file('/nope')->token())->getMessage());
    $this->assertSame('ElevenLabs WIF source_token_unavailable: file source ' . $this->dir . ' is not a regular file', self::wifError(fn() => TokenSources::file($this->dir)->token())->getMessage());
    file_put_contents($this->dir . '/big', str_repeat('x', 16 * 1024 + 1));
    $this->assertStringEndsWith('is over 16 KB', self::wifError(fn() => TokenSources::file($this->dir . '/big')->token())->getMessage());
    $e = self::wifError(fn() => TokenSources::env('WIF_TEST_UNSET')->token());
    $this->assertSame('ElevenLabs WIF source_token_unavailable: WIF_TEST_UNSET is unset or empty', $e->getMessage());
    $this->assertTrue($e->isPermanent());
  }

  // --- exchange ---

  /** @var list<float> The exchanger's sleeps. */
  private array $waits = [];

  /** @var list<FakeApi> The transport holds its HTTP client weakly, as a client's RawClient owns it; this owns them here. */
  public array $owners = [];

  private function exchanger(FakeApi $api, ?\ElevenLabs\Wif\TokenSource $source = null): Exchanger
  {
    $this->owners[] = $api;
    $credentials = new WorkloadIdentityCredentials(self::POOL, self::RESOURCE, $source ?? TokenSources::file($this->sourceFile()));
    $exchanger = new Exchanger(
      'https://api.example.test',
      $credentials,
      new ExchangeTransport($api, HttpClientBuilder::requestFactory(), HttpClientBuilder::streamFactory())
    );
    $exchanger->sleeper = function (float $seconds): void {
      $this->waits[] = $seconds;
    };
    return $exchanger;
  }

  public function testRateLimitsAreRetriedThreeTimesWithBackoff(): void
  {
    $api = new FakeApi();
    $api->exchangeAnswers = array_fill(0, 4, FakeApi::json(429, []));
    $e = self::wifError(fn() => $this->exchanger($api)->exchange());
    $this->assertSame('ElevenLabs WIF exchange_unavailable: rate limited (HTTP 429)', $e->getMessage());
    $this->assertCount(3, $this->waits);
    foreach ([1.0, 2.0, 4.0] as $i => $base) {
      $this->assertEqualsWithDelta($base, $this->waits[$i], $base * 0.2 + 1e-9);
    }
  }

  public function testRetryAfterIsHonoredAndCapped(): void
  {
    $api = new FakeApi();
    $api->exchangeAnswers = [FakeApi::json(429, [], ['Retry-After' => '3']), FakeApi::json(429, [], ['Retry-After' => '30'])];
    $this->assertSame('tok-1', $this->exchanger($api)->exchange()->accessToken);
    $this->assertSame([3.0, 10.0], $this->waits);
  }

  public function testServerErrorsAreRetriedTwiceAndOthersFailAtOnce(): void
  {
    $api = new FakeApi();
    $api->exchangeAnswers = array_fill(0, 3, FakeApi::json(503, []));
    $this->assertSame('ElevenLabs WIF exchange_unavailable: HTTP 503', self::wifError(fn() => $this->exchanger($api)->exchange())->getMessage());
    $this->assertCount(2, $this->waits);
    $this->assertEqualsWithDelta(0.5, $this->waits[0], 0.1 + 1e-9);
    $this->assertEqualsWithDelta(1.0, $this->waits[1], 0.2 + 1e-9);

    $api = new FakeApi();
    $api->exchangeAnswers = [FakeApi::json(403, [])];
    $this->waits = [];
    $this->assertSame('ElevenLabs WIF exchange_unavailable: HTTP 403', self::wifError(fn() => $this->exchanger($api)->exchange())->getMessage());
    $this->assertSame([], $this->waits);
  }

  public function testAPermanentSourceErrorIsNotRetried(): void
  {
    $api = new FakeApi();
    $e = self::wifError(fn() => $this->exchanger($api, TokenSources::env('WIF_TEST_UNSET'))->exchange());
    $this->assertSame(Category::SourceTokenUnavailable, $e->category());
    $this->assertSame([], $this->waits);
    $this->assertSame([], $api->requests);
  }

  public function testATransientSourceErrorIsRetried(): void
  {
    $calls = 0;
    $source = TokenSources::callback(function () use (&$calls): string {
      if (++$calls < 3) {
        throw new \RuntimeException('secret detail');
      }
      return self::SOURCE_TOKEN;
    });
    $this->assertSame('tok-1', $this->exchanger(new FakeApi(), $source)->exchange()->accessToken);
    $this->assertSame(3, $calls);
  }

  public function testACallbackErrorDoesNotLeakItsMessage(): void
  {
    $source = TokenSources::callback(fn() => throw new \RuntimeException('secret detail'));
    $e = self::wifError(fn() => $this->exchanger(new FakeApi(), $source)->exchange());
    $this->assertSame('ElevenLabs WIF source_token_unavailable: callback source returned an error', $e->getMessage());
  }

  public function testMalformedSuccessResponses(): void
  {
    $good = ['access_token' => 'a', 'issued_token_type' => 'i', 'token_type' => 'Bearer', 'expires_in' => 60];
    foreach ([
      'not json',
      '[]',
      json_encode(['access_token' => ''] + $good),
      json_encode(['expires_in' => 0] + $good),
      json_encode(['expires_in' => '60'] + $good),
      json_encode(['token_type' => null] + $good),
      json_encode(array_diff_key($good, ['issued_token_type' => 1])),
    ] as $body) {
      $e = self::wifError(fn() => Exchanger::parseSuccess($body, 0));
      $this->assertSame('ElevenLabs WIF exchange_unavailable: malformed 200 response', $e->getMessage(), $body);
    }
    $this->assertSame('', Exchanger::parseSuccess(json_encode($good), 0)->scope);
  }

  public function testA400WithoutJsonIsStillARejection(): void
  {
    $e = Exchanger::rejected('<html>', 'a.b.c');
    $this->assertSame(Category::ExchangeRejected, $e->category());
    $this->assertSame('ElevenLabs WIF token exchange rejected (None): None', $e->getMessage());
  }

  // --- the SDK's own exchange transport (ext-curl) ---

  private function curlExchanger(): Exchanger
  {
    $credentials = new WorkloadIdentityCredentials(self::POOL, self::RESOURCE, TokenSources::file($this->sourceFile()));
    $exchanger = new Exchanger(self::$server->url, $credentials, new ExchangeTransport());
    $exchanger->sleeper = static function (float $s): void {
    };
    return $exchanger;
  }

  public function testTheOwnTransportNeverFollowsARedirect(): void
  {
    self::$server->answer(['POST /v1/oidc/token' => ['status' => 307, 'headers' => ['Location' => '/elsewhere']]]);
    $e = self::wifError(fn() => $this->curlExchanger()->exchange());
    $this->assertSame('ElevenLabs WIF exchange_unavailable: HTTP 307', $e->getMessage());
    $this->assertCount(1, self::$server->requests());
  }

  public function testTheExchangeBodyLimitAppliesWhileReading(): void
  {
    self::$server->answer(['POST /v1/oidc/token' => ['status' => 200, 'repeat' => (1 << 20) + 4096, 'stall' => 8]]);
    $started = microtime(true);
    $e = self::wifError(fn() => $this->curlExchanger()->exchange());
    $this->assertSame('ElevenLabs WIF exchange_unavailable: malformed 200 response', $e->getMessage());
    $this->assertLessThan(5, microtime(true) - $started);
  }

  // --- sources over HTTP ---

  public function testGitHubActionsSource(): void
  {
    self::$server->answer(['GET /gh' => ['body' => json_encode(['value' => self::SOURCE_TOKEN])]]);
    $this->setEnv('ACTIONS_ID_TOKEN_REQUEST_URL', self::$server->url . '/gh?api-version=2.0');
    $this->setEnv('ACTIONS_ID_TOKEN_REQUEST_TOKEN', 'request-token');
    $credentials = new WorkloadIdentityCredentials(self::POOL, self::RESOURCE, TokenSources::githubActions());
    $this->assertSame(self::SOURCE_TOKEN, $credentials->tokenSource->token());
    $request = self::$server->requests()[0];
    $this->assertSame('/gh?api-version=2.0&audience=' . rawurlencode(self::POOL), $request['uri']);
    $this->assertSame('Bearer request-token', $request['headers']['authorization']);

    $this->setEnv('ACTIONS_ID_TOKEN_REQUEST_URL', 'http://github.example.test/gh');
    $e = self::wifError(fn() => $credentials->tokenSource->token());
    $this->assertSame('ElevenLabs WIF source_token_unavailable: ACTIONS_ID_TOKEN_REQUEST_URL must be https (plain http only on loopback)', $e->getMessage());
    $this->assertTrue($e->isPermanent());
    $this->setEnv('ACTIONS_ID_TOKEN_REQUEST_URL', null);
    $this->assertSame('ElevenLabs WIF source_token_unavailable: ACTIONS_ID_TOKEN_REQUEST_URL not set', self::wifError(fn() => $credentials->tokenSource->token())->getMessage());
  }

  public function testGcpSource(): void
  {
    $path = '/computeMetadata/v1/instance/service-accounts/default/identity';
    self::$server->answer(['GET ' . $path => ['body' => self::SOURCE_TOKEN]]);
    $this->setEnv('GCE_METADATA_HOST', substr(self::$server->url, strlen('http://')));
    $this->assertSame(self::SOURCE_TOKEN, TokenSources::gcp('aud 1')->token());
    $request = self::$server->requests()[0];
    $this->assertSame($path . '?audience=aud%201&format=full', $request['uri']);
    $this->assertSame('Google', $request['headers']['metadata-flavor']);
    foreach (['127.0.0.1/x', 'user@host', 'host:port'] as $bad) {
      $this->setEnv('GCE_METADATA_HOST', $bad);
      $this->assertSame('ElevenLabs WIF source_token_unavailable: GCE_METADATA_HOST is not a host', self::wifError(fn() => TokenSources::gcp('a')->token())->getMessage());
    }
  }

  public function testAzureSource(): void
  {
    self::$server->answer(['GET /metadata/identity/oauth2/token' => ['body' => json_encode(['access_token' => self::SOURCE_TOKEN])]]);
    $this->setEnv('AZURE_POD_IDENTITY_AUTHORITY_HOST', self::$server->url . '/');
    $this->assertSame(self::SOURCE_TOKEN, TokenSources::azure('api://x', 'client-1')->token());
    $request = self::$server->requests()[0];
    $this->assertSame('/metadata/identity/oauth2/token?api-version=2018-02-01&resource=api%3A%2F%2Fx&client_id=client-1', $request['uri']);
    $this->assertSame('true', $request['headers']['metadata']);

    $this->setEnv('AZURE_POD_IDENTITY_AUTHORITY_HOST', null);
    $this->setEnv('IDENTITY_ENDPOINT', 'http://localhost:1/msi');
    $e = self::wifError(fn() => TokenSources::azure('a')->token());
    $this->assertStringContainsString('IDENTITY_ENDPOINT is set', $e->getMessage());
    $this->assertTrue($e->isPermanent());
  }

  public function testAwsSourceSignsTheStsRequest(): void
  {
    $xml = '<GetWebIdentityTokenResponse><GetWebIdentityTokenResult><WebIdentityToken>' . self::SOURCE_TOKEN .
      '</WebIdentityToken></GetWebIdentityTokenResult></GetWebIdentityTokenResponse>';
    self::$server->answer(['POST /' => ['body' => $xml]]);
    $this->setEnv('AWS_ACCESS_KEY_ID', 'AKIDEXAMPLE');
    $this->setEnv('AWS_SECRET_ACCESS_KEY', 'secret');
    $this->setEnv('AWS_SESSION_TOKEN', 'session');
    $this->setEnv('AWS_REGION', 'eu-west-1');
    $this->setEnv('AWS_ENDPOINT_URL_STS', self::$server->url . '/');
    $this->assertSame(self::SOURCE_TOKEN, TokenSources::aws('aud')->token());
    $request = self::$server->requests()[0];
    $this->assertSame('Action=GetWebIdentityToken&Version=2011-06-15&Audience.member.1=aud&SigningAlgorithm=RS256&DurationSeconds=300', $request['body']);
    $this->assertMatchesRegularExpression(
      '#^AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/\d{8}/eu-west-1/sts/aws4_request, SignedHeaders=content-type;host;x-amz-date;x-amz-security-token, Signature=[0-9a-f]{64}$#',
      $request['headers']['authorization']
    );
    $this->assertSame('session', $request['headers']['x-amz-security-token']);
  }

  public function testAwsSourceWithoutXmlReaderIsConfigInvalidBeforeAnyRequest(): void
  {
    self::$server->answer([]);
    $this->setEnv('AWS_ACCESS_KEY_ID', 'AKIDEXAMPLE');
    $this->setEnv('AWS_SECRET_ACCESS_KEY', 'secret');
    $this->setEnv('AWS_REGION', 'eu-west-1');
    $this->setEnv('AWS_ENDPOINT_URL_STS', self::$server->url . '/');
    AwsSource::$extensionLoaded = static fn(string $name): bool => $name !== 'xmlreader';
    try {
      $e = self::wifError(fn() => TokenSources::aws('aud')->token());
    } finally {
      AwsSource::$extensionLoaded = null;
    }
    $this->assertSame('ElevenLabs WIF config_invalid: the aws source needs the xmlreader extension', $e->getMessage());
    $this->assertSame([], self::$server->requests());
  }

  public function testAwsSourceRules(): void
  {
    $this->setEnv('AWS_WEB_IDENTITY_TOKEN_FILE', '/var/run/token');
    $this->assertStringContainsString('IRSA is not supported', self::wifError(fn() => TokenSources::aws('a')->token())->getMessage());
    $this->setEnv('AWS_WEB_IDENTITY_TOKEN_FILE', null);
    foreach (['http://example.test/creds', 'ftp://127.0.0.1/'] as $bad) {
      $this->assertStringContainsString('must be https, loopback', self::wifError(fn() => AwsSource::requireContainerUri($bad))->getMessage());
    }
    $this->assertSame('http://169.254.170.23/v1', AwsSource::requireContainerUri('http://169.254.170.23/v1'));
    $this->assertSame('http://[fd00:ec2::23]/v1', AwsSource::requireContainerUri('http://[fd00:ec2::23]/v1'));
    foreach (['creds', '@evil.test/x', ':8080/x'] as $bad) {
      $this->assertStringContainsString('must be a path starting with /', self::wifError(fn() => AwsSource::containerRelativeUrl($bad))->getMessage());
    }
    $this->assertSame('http://169.254.170.2/v2/creds', AwsSource::containerRelativeUrl('/v2/creds'));
    $this->assertSame('ElevenLabs WIF source_token_unavailable: STS response is not XML', self::wifError(fn() => AwsSource::webIdentityToken('<!DOCTYPE x [<!ENTITY e "y">]><a>&e;</a>'))->getMessage());
    $this->assertSame('ElevenLabs WIF source_token_unavailable: STS response has no WebIdentityToken', self::wifError(fn() => AwsSource::webIdentityToken('<a/>'))->getMessage());
  }

  public function testASourceNeverFollowsARedirect(): void
  {
    $path = '/computeMetadata/v1/instance/service-accounts/default/identity';
    self::$server->answer(['GET ' . $path => ['status' => 302, 'headers' => ['Location' => '/elsewhere']]]);
    $this->setEnv('GCE_METADATA_HOST', substr(self::$server->url, strlen('http://')));
    $this->assertSame('ElevenLabs WIF source_token_unavailable: gcp source answered HTTP 302', self::wifError(fn() => TokenSources::gcp('a')->token())->getMessage());
    $this->assertCount(1, self::$server->requests());
  }

  public function testASourceAnswerIsCappedAsItIsRead(): void
  {
    $path = '/computeMetadata/v1/instance/service-accounts/default/identity';
    self::$server->answer(['GET ' . $path => ['repeat' => 64 * 1024 + 4096, 'stall' => 8]]);
    $this->setEnv('GCE_METADATA_HOST', substr(self::$server->url, strlen('http://')));
    $started = microtime(true);
    $credentials = new WorkloadIdentityCredentials(self::POOL, self::RESOURCE, TokenSources::gcp());
    $exchanger = new Exchanger('https://api.example.test', $credentials, new ExchangeTransport());
    $e = self::wifError(fn() => $exchanger->fetchSourceToken());
    $this->assertSame('ElevenLabs WIF source_token_unavailable: gcp source returned a token over 16 KB', $e->getMessage());
    $this->assertLessThan(3, microtime(true) - $started);
  }

  public function testMetadataSourcesBypassTheProxyAndInternetSourcesUseIt(): void
  {
    $path = '/computeMetadata/v1/instance/service-accounts/default/identity';
    self::$server->answer([
      'GET ' . $path => ['body' => self::SOURCE_TOKEN],
      'GET /gh' => ['body' => json_encode(['value' => self::SOURCE_TOKEN])],
    ]);
    $dead = 'http://127.0.0.1:9';
    foreach (['http_proxy', 'HTTPS_PROXY', 'ALL_PROXY', 'NO_PROXY', 'no_proxy'] as $name) {
      $this->setEnv($name, str_contains(strtolower($name), 'no_') ? null : $dead);
    }
    $this->setEnv('GCE_METADATA_HOST', substr(self::$server->url, strlen('http://')));
    $this->assertSame(self::SOURCE_TOKEN, TokenSources::gcp('a')->token());
    $this->setEnv('ACTIONS_ID_TOKEN_REQUEST_URL', self::$server->url . '/gh');
    $this->setEnv('ACTIONS_ID_TOKEN_REQUEST_TOKEN', 't');
    $this->assertSame('ElevenLabs WIF source_token_unavailable: github_actions source: request failed', self::wifError(fn() => TokenSources::githubActions('a')->token())->getMessage());
  }

  // --- the HTTP transport ---

  private function transport(FakeApi $api): WorkloadIdentityHttpClient
  {
    $auth = WorkloadIdentityAuth::fromOptions([
      'baseUrl' => 'https://api.example.test',
      'client' => $api,
      'workloadIdentity' => new WorkloadIdentityCredentials(self::POOL, self::RESOURCE, TokenSources::file($this->sourceFile())),
    ]);
    return new WorkloadIdentityHttpClient($auth, $api, 0);
  }

  public function testABodyThatCannotBeReplayedIsTokenRejected(): void
  {
    $api = new FakeApi();
    $api->apiAnswers = [FakeApi::json(401, ['detail' => ['status' => 'invalid_wif_token']])];
    $pipe = popen('echo body', 'r');
    $request = (new Request('POST', 'https://api.example.test/v1/upload'))->withBody(Stream::create($pipe));
    $this->assertFalse($request->getBody()->isSeekable());
    $e = self::wifError(fn() => $this->transport($api)->sendRequest($request));
    $this->assertSame('ElevenLabs WIF token_rejected: the token expired and the request body cannot be replayed', $e->getMessage());
    $this->assertCount(1, $api->apiCalls());
  }

  public function testA401BodyStaysReadableAfterThePeek(): void
  {
    $api = new FakeApi();
    $pipe = popen('printf \'{"detail":"nope"}\'', 'r');
    $api->apiAnswers = [new \Nyholm\Psr7\Response(401, [], Stream::create($pipe))];
    $response = $this->transport($api)->sendRequest(new Request('GET', 'https://api.example.test/v1/user'));
    $this->assertSame(401, $response->getStatusCode());
    $this->assertSame('{"detail":"nope"}', (string) $response->getBody());
  }

  public function testAnEndless401BodyIsReadOnlyUpToThePeekLimit(): void
  {
    $api = new FakeApi();
    $endless = new EndlessStream('{"detail":"nope"}' . str_repeat(' ', 70 * 1024));
    $api->apiAnswers = [new \Nyholm\Psr7\Response(401, [], $endless)];
    $response = $this->transport($api)->sendRequest(new Request('GET', 'https://api.example.test/v1/user'));
    $this->assertSame(401, $response->getStatusCode());
    $this->assertLessThanOrEqual(64 * 1024, $endless->served, 'the 401 body was read past the peek limit');
    $this->assertStringStartsWith('{"detail":"nope"}', $response->getBody()->read(17));
    $this->assertSame(17, $response->getBody()->tell());
  }

  public function testAReplayableBodyIsSentAgainInFull(): void
  {
    $api = new FakeApi();
    $api->apiAnswers = [FakeApi::json(401, ['detail' => ['status' => 'invalid_wif_token']])];
    $request = (new Request('POST', 'https://api.example.test/v1/x'))->withBody(Stream::create('payload'));
    $this->transport($api)->sendRequest($request);
    $calls = $api->apiCalls();
    $this->assertSame(['payload', 'payload'], [$calls[0]['body'], $calls[1]['body']]);
  }

  // --- WebSocket messages ---

  public function testOnlyASmallAuthErrorMessageCounts(): void
  {
    $this->assertTrue(AuthErrorWatcher::isAuthError('{"message_type":"auth_error"}'));
    $this->assertFalse(AuthErrorWatcher::isAuthError('{"message_type":"error","text":"auth_error"}'));
    $this->assertFalse(AuthErrorWatcher::isAuthError('{"message_type":"auth_error","pad":"' . str_repeat('x', 4096) . '"}'));
  }

  // --- clock ---

  public function testTheClockCountsSuspendAndNeverGoesBack(): void
  {
    $mono = 100.0;
    $wall = 1000.0;
    WifClock::$monotonic = function () use (&$mono) {
      return $mono;
    };
    WifClock::$wall = function () use (&$wall) {
      return $wall;
    };
    $this->assertSame(100.0, WifClock::suspendAwareNow());
    $mono += 0.5;
    $wall += 600; // suspended for 10 minutes
    $this->assertEqualsWithDelta(700.0, WifClock::suspendAwareNow(), 1e-9);
    $mono += 1;
    $wall += 1;
    $this->assertEqualsWithDelta(701.0, WifClock::suspendAwareNow(), 1e-9);
    $wall -= 2001; // set back
    $this->assertEqualsWithDelta(701.0, WifClock::suspendAwareNow(), 1e-9);
    $mono += 1;
    $wall += 1;
    $this->assertEqualsWithDelta(702.0, WifClock::suspendAwareNow(), 1e-9);
    $mono += 0.1;
    $wall += 600; // a suspend after the set-back still counts
    $this->assertEqualsWithDelta(1302.0, WifClock::suspendAwareNow(), 1e-9);
  }

  public function testFrequentReadsDoNotAddUpRounding(): void
  {
    $micros = 0;
    WifClock::$monotonic = function () use (&$micros) {
      return $micros / 1e6;
    };
    WifClock::$wall = function () use (&$micros) {
      return floor($micros / 1000) / 1000; // whole milliseconds
    };
    $value = 0.0;
    for ($micros = 0; $micros <= 1_000_000; $micros += 100) {
      $value = WifClock::suspendAwareNow();
    }
    $this->assertEqualsWithDelta(1.0, $value, 0.002);
  }

  public function testTheTestClockFileMustHoldANumber(): void
  {
    file_put_contents($this->clockFile, 'soon');
    $this->assertSame('ElevenLabs WIF config_invalid: test clock ' . $this->clockFile . ' is not a number', self::wifError(fn() => WifClock::now())->getMessage());
  }
}
