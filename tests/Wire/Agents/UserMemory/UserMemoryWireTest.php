<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Agents\UserMemory;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class UserMemoryWireTest extends TestCase
{
  public function testEraseSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "erased_at_unix_secs": 1,
          "opted_out": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $request = new \ElevenLabs\Agents\UserMemory\Requests\EraseUserMemoryRequestModel([
      'userId' => 'user_id',
      'optOut' => false
    ]);
    $sdk->agents->userMemory->erase(
      request: $request,
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/user-memory/erase$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testExportSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "agent_id": "test-value",
          "user_id": "test-value",
          "exported_at_unix_secs": 1,
          "entities": [
              {
                  "id": "test-value",
                  "name": "test-value",
                  "type": "test-value",
                  "is_user": true,
                  "relations": [
                      {
                          "id": "test-value",
                          "attribute": "test-value",
                          "text": "test-value",
                          "valid_from": "test-value",
                          "valid_to": "test-value",
                          "learned_at_unix_secs": 1,
                          "invalidated_at_unix_secs": 1,
                          "reference_count": 1,
                          "last_seen_conversation_id": "test-value"
                      }
                  ],
                  "facts": [
                      {
                          "id": "test-value",
                          "attribute": "test-value",
                          "text": "test-value",
                          "valid_from": "test-value",
                          "valid_to": "test-value",
                          "learned_at_unix_secs": 1,
                          "invalidated_at_unix_secs": 1,
                          "reference_count": 1,
                          "last_seen_conversation_id": "test-value"
                      }
                  ],
                  "events": [
                      {
                          "id": "test-value",
                          "attribute": "test-value",
                          "text": "test-value",
                          "valid_from": "test-value",
                          "valid_to": "test-value",
                          "learned_at_unix_secs": 1,
                          "invalidated_at_unix_secs": 1,
                          "reference_count": 1,
                          "last_seen_conversation_id": "test-value"
                      }
                  ]
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $request = new \ElevenLabs\Agents\UserMemory\Requests\ExportUserMemoryRequestModel([
      'userId' => 'user_id'
    ]);
    $sdk->agents->userMemory->export(
      request: $request,
      agentId: 'agent_3701k3ttaq12ewp8b7qv5rfyszkz'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/convai/agents/[^/]+/user-memory/export$#',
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
