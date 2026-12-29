<?php

declare(strict_types=1);

namespace ElevenLabs\Wif;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * @internal Sends the token exchange POST: through the caller's PSR-18 client when one was given (reaching the API
 * may need its proxy or TLS settings), otherwise through ext-curl. Redirects are never followed where the client
 * allows turning them off (ext-curl, Guzzle, Symfony); another PSR-18 client follows its own settings.
 */
final class ExchangeTransport
{
  public function __construct(
    private readonly ?ClientInterface $client = null,
    private readonly ?RequestFactoryInterface $requestFactory = null,
    private readonly ?StreamFactoryInterface $streamFactory = null
  ) {
  }

  /**
   * @return array{status: int, body: string, retryAfter: ?string}
   * @throws HttpFailure
   */
  public function post(string $url, string $form, float $timeout, int $maxBytes): array
  {
    $headers = ['Content-Type' => 'application/x-www-form-urlencoded', 'Accept' => 'application/json'];
    if ($this->client === null || $this->requestFactory === null || $this->streamFactory === null) {
      return Http::send('POST', $url, $headers, $form, $timeout, $maxBytes, false);
    }
    $request = $this->requestFactory->createRequest('POST', $url)
      ->withBody($this->streamFactory->createStream($form));
    foreach ($headers as $name => $value) {
      $request = $request->withHeader($name, $value);
    }
    $started = microtime(true);
    try {
      $guzzle = self::guzzle($this->client);
      if ($guzzle !== null) {
        $response = $guzzle->send($request, [
          'allow_redirects' => false,
          'http_errors' => false,
          'timeout' => $timeout,
          'connect_timeout' => $timeout,
          'read_timeout' => $timeout,
          'stream' => true,
        ]);
      } elseif (
        class_exists('Symfony\Component\HttpClient\Psr18Client') &&
        $this->client instanceof \Symfony\Component\HttpClient\Psr18Client
      ) {
        $response = $this->client
          ->withOptions(['max_redirects' => 0, 'timeout' => $timeout, 'max_duration' => $timeout])
          ->sendRequest($request);
      } else {
        $response = $this->client->sendRequest($request);
      }
      $body = $response->getBody();
      $data = '';
      while (strlen($data) < $maxBytes && !$body->eof()) {
        if (microtime(true) - $started > $timeout) {
          throw new HttpFailure('timed out');
        }
        $chunk = $body->read(min(8192, $maxBytes - strlen($data)));
        if ($chunk === '') {
          break;
        }
        $data .= $chunk;
      }
      $body->close();
    } catch (HttpFailure $e) {
      throw $e;
    } catch (\Throwable $e) {
      // Names the kind only: transport errors carry URLs, which must not reach messages.
      throw new HttpFailure(stripos($e->getMessage(), 'timed out') !== false ? 'timed out' : 'request failed');
    }
    $retryAfter = $response->getHeaderLine('Retry-After');
    return [
      'status' => $response->getStatusCode(),
      'body' => $data,
      'retryAfter' => $retryAfter === '' ? null : $retryAfter,
    ];
  }

  /** The Guzzle client behind $client, if any; php-http/guzzle7-adapter keeps it in a private property. */
  private static function guzzle(ClientInterface $client): ?\GuzzleHttp\ClientInterface
  {
    if (!interface_exists('GuzzleHttp\ClientInterface')) {
      return null;
    }
    if ($client instanceof \GuzzleHttp\ClientInterface) {
      return $client;
    }
    if (class_exists('Http\Adapter\Guzzle7\Client') && $client instanceof \Http\Adapter\Guzzle7\Client) {
      try {
        $inner = (new \ReflectionProperty($client, 'guzzle'))->getValue($client);
        return $inner instanceof \GuzzleHttp\ClientInterface ? $inner : null;
      } catch (\ReflectionException) {
        return null;
      }
    }
    return null;
  }
}
