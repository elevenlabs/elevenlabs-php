<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wif;

use Nyholm\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/** An in-process PSR-18 client standing in for the API and its token endpoint; records every request. */
final class FakeApi implements ClientInterface
{
  /** @var list<array{method: string, url: string, headers: array<string, string>, body: string}> */
  public array $requests = [];
  /** @var list<ResponseInterface|\Closure(RequestInterface): ResponseInterface> Queued exchange answers. */
  public array $exchangeAnswers = [];
  /** @var list<ResponseInterface> Queued API answers; empty means 200 []. */
  public array $apiAnswers = [];
  public int $issued = 0;

  public function sendRequest(RequestInterface $request): ResponseInterface
  {
    $body = $request->getBody();
    if ($body->isSeekable()) {
      $body->rewind();
    }
    $headers = [];
    foreach ($request->getHeaders() as $name => $values) {
      $headers[strtolower($name)] = implode(', ', $values);
    }
    $this->requests[] = [
      'method' => $request->getMethod(),
      'url' => (string) $request->getUri(),
      'headers' => $headers,
      'body' => (string) $body,
    ];
    if ($request->getUri()->getPath() === '/v1/oidc/token') {
      $answer = array_shift($this->exchangeAnswers);
      if ($answer instanceof \Closure) {
        return $answer($request);
      }
      return $answer ?? self::token('tok-' . ++$this->issued);
    }
    return array_shift($this->apiAnswers) ?? new Response(200, ['Content-Type' => 'application/json'], '[]');
  }

  public static function token(string $token, float|int $expiresIn = 3600): ResponseInterface
  {
    return new Response(200, ['Content-Type' => 'application/json'], json_encode([
      'access_token' => $token,
      'issued_token_type' => 'urn:ietf:params:oauth:token-type:access_token',
      'token_type' => 'Bearer',
      'expires_in' => $expiresIn,
      'scope' => 'text_to_speech',
    ]));
  }

  public static function json(int $status, mixed $body, array $headers = []): ResponseInterface
  {
    return new Response($status, ['Content-Type' => 'application/json'] + $headers, json_encode($body));
  }

  /** @return list<array{method: string, url: string, headers: array<string, string>, body: string}> */
  public function exchanges(): array
  {
    return array_values(array_filter($this->requests, static fn($r) => str_ends_with(parse_url($r['url'], PHP_URL_PATH), '/v1/oidc/token')));
  }

  /** @return list<array{method: string, url: string, headers: array<string, string>, body: string}> */
  public function apiCalls(): array
  {
    return array_values(array_filter($this->requests, static fn($r) => !str_ends_with(parse_url($r['url'], PHP_URL_PATH), '/v1/oidc/token')));
  }
}
