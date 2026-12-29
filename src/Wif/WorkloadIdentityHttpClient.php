<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use ElevenLabs\Core\Client\RetryDecoratingClient;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * @internal The client's transport under WIF: sends the token, never xi-api-key, and retries once with a fresh
 * token on a 401 invalid_wif_token. Extends the retrying client so Guzzle timeouts and streaming keep working.
 */
final class WorkloadIdentityHttpClient extends RetryDecoratingClient
{
  private const INVALID_WIF_TOKEN = 'invalid_wif_token';
  private const MAX_UNAUTHORIZED_PEEK = 64 * 1024;

  public function __construct(private readonly WorkloadIdentityAuth $auth, ClientInterface $client, int $maxRetries = 2)
  {
    parent::__construct($client, $maxRetries);
  }

  public function send(
    RequestInterface $request,
    ?float $timeout = null,
    ?int $maxRetries = null,
    ?array $policy = null,
    bool $stream = false
  ): ResponseInterface {
    // There is no API key under WIF: whatever xi-api-key the headers carry never goes out, to any host.
    $request = $request->withoutHeader('xi-api-key');
    // Only the bound base URL's origin gets the token: a per-call base URL may point anywhere.
    $manager = $this->auth->managerFor((string) $request->getUri());
    if ($manager === null) {
      return parent::send($request, $timeout, $maxRetries, $policy, $stream);
    }
    if (!Urls::isHttpsOrLoopback((string) $request->getUri())) {
      throw WorkloadIdentityException::configInvalid('the request URL must be https (plain http only on loopback)');
    }
    $token = $manager->get();
    $response = parent::send(self::withToken($request, $token), $timeout, $maxRetries, $policy, $stream);
    [$rejected, $response] = $this->isInvalidWifToken($response);
    if (!$rejected) {
      return $response;
    }
    $response->getBody()->close();
    $manager->invalidate($token);
    $body = $request->getBody();
    if (!$body->isSeekable()) {
      throw WorkloadIdentityException::tokenRejected('the token expired and the request body cannot be replayed');
    }
    $body->rewind();
    $token = $manager->get();
    $response = parent::send(self::withToken($request, $token), $timeout, $maxRetries, $policy, $stream);
    [$rejected, $response] = $this->isInvalidWifToken($response);
    if ($rejected) {
      $response->getBody()->close();
      $manager->invalidate($token); // so the next request exchanges again instead of sending it
      throw WorkloadIdentityException::tokenRejected('the API rejected a fresh token');
    }
    return $response;
  }

  private static function withToken(RequestInterface $request, string $token): RequestInterface
  {
    return $request->withHeader('Authorization', 'Bearer ' . $token);
  }

  /**
   * Reads a bounded prefix of a 401's body only, and leaves the body readable from the start.
   *
   * @return array{0: bool, 1: ResponseInterface}
   */
  private function isInvalidWifToken(ResponseInterface $response): array
  {
    if ($response->getStatusCode() !== 401) {
      return [false, $response];
    }
    $body = $response->getBody();
    $prefix = '';
    while (strlen($prefix) < self::MAX_UNAUTHORIZED_PEEK && !$body->eof()) {
      $chunk = $body->read(self::MAX_UNAUTHORIZED_PEEK - strlen($prefix));
      if ($chunk === '') {
        break;
      }
      $prefix .= $chunk;
    }
    if ($body->isSeekable()) {
      $body->rewind();
    } else {
      $response = $response->withBody(self::rebuilt($prefix, $body));
    }
    $fields = SourceHttp::decode($prefix);
    $status = is_array($fields) && is_array($fields['detail'] ?? null) ? ($fields['detail']['status'] ?? null) : null;
    return [$status === self::INVALID_WIF_TOKEN, $response];
  }

  /** A readable stream of $prefix followed by the rest of $rest. */
  private static function rebuilt(string $prefix, StreamInterface $rest): StreamInterface
  {
    $copy = fopen('php://temp', 'w+b');
    fwrite($copy, $prefix);
    while (!$rest->eof()) {
      $chunk = $rest->read(8192);
      if ($chunk === '') {
        break;
      }
      fwrite($copy, $chunk);
    }
    rewind($copy);
    return \ElevenLabs\Core\Client\HttpClientBuilder::streamFactory()->createStreamFromResource($copy);
  }
}
