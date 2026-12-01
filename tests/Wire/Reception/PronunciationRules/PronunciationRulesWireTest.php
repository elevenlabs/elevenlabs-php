<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\PronunciationRules;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class PronunciationRulesWireTest extends TestCase
{
  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "rules": [
              {
                  "word": "test-value",
                  "pronunciation": "test-value"
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->pronunciationRules->get(
      request: new \ElevenLabs\Reception\PronunciationRules\Requests\GetPronunciationRulesRequest([
        'xiWorkspaceId' => 'xi-workspace-id'
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/pronunciation-rules$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testSetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "rules": [
              {
                  "word": "test-value",
                  "pronunciation": "test-value"
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $receptionPronunciationRule = new \ElevenLabs\Types\ReceptionPronunciationRule([
      'word' => 'nisi sed',
      'pronunciation' => 'cillum velit'
    ]);

    $request = new \ElevenLabs\Reception\PronunciationRules\Requests\ReceptionSetPronunciationRulesRequest(
      [
        'xiWorkspaceId' => 'xi-workspace-id',
        'rules' => []
      ]
    );
    $sdk->reception->pronunciationRules->set(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PUT', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/pronunciation-rules$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  /**
   * @return ClientInterface&object{requests: list<RequestInterface>}
   */
  private function transport(int $status, string $body): ClientInterface
  {
    return new class ($status, $body) implements ClientInterface {
      /** @var list<RequestInterface> */
      public array $requests = [];

      public function __construct(private int $status, private string $body)
      {
      }

      public function sendRequest(RequestInterface $request): ResponseInterface
      {
        $this->requests[] = $request;

        return new \GuzzleHttp\Psr7\Response(
          $this->status,
          ['Content-Type' => 'application/json'],
          $this->body
        );
      }
    };
  }
}
