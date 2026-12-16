<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\Workspaces\Usage;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class UsageWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "start_unix": 1,
          "end_unix": 1,
          "workspaces": [
              {
                  "channels": [
                      {
                          "channel": "phone",
                          "quantity": 1
                      }
                  ],
                  "llm_tokens": [
                      {
                          "charge_type": "llm_input_tokens",
                          "model": "gpt-4o-mini",
                          "quantity": 1
                      }
                  ],
                  "workspace_id": "test-value",
                  "business_name": "test-value",
                  "metadata": {
                      "key": "test-value"
                  },
                  "phone_numbers": [
                      "test-value"
                  ],
                  "receptionists": [
                      {
                          "channels": [
                              {
                                  "channel": "phone",
                                  "quantity": 1
                              }
                          ],
                          "llm_tokens": [
                              {
                                  "charge_type": "llm_input_tokens",
                                  "model": "gpt-4o-mini",
                                  "quantity": 1
                              }
                          ],
                          "agent_id": "test-value"
                      }
                  ]
              }
          ],
          "next_cursor": "test-value",
          "has_more": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->workspaces->usage->list(
      request: new \ElevenLabs\Reception\Workspaces\Usage\Requests\ListUsageRequest([
        'startUnix' => 2,
        'endUnix' => 6,
        'cursor' => 'cursor',
        'pageSize' => 50
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/usage$#',
      rawurldecode($sent->getUri()->getPath())
    );
    parse_str($sent->getUri()->getQuery(), $query);
    $this->assertArrayHasKey('start_unix', $query);
    $this->assertArrayHasKey('end_unix', $query);
  }

  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "channels": [
              {
                  "channel": "phone",
                  "quantity": 1
              }
          ],
          "llm_tokens": [
              {
                  "charge_type": "llm_input_tokens",
                  "model": "gpt-4o-mini",
                  "quantity": 1
              }
          ],
          "workspace_id": "test-value",
          "business_name": "test-value",
          "metadata": {
              "key": "test-value"
          },
          "phone_numbers": [
              "test-value"
          ],
          "receptionists": [
              {
                  "channels": [
                      {
                          "channel": "phone",
                          "quantity": 1
                      }
                  ],
                  "llm_tokens": [
                      {
                          "charge_type": "llm_input_tokens",
                          "model": "gpt-4o-mini",
                          "quantity": 1
                      }
                  ],
                  "agent_id": "test-value"
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->workspaces->usage->get(
      request: new \ElevenLabs\Reception\Workspaces\Usage\Requests\GetUsageRequest([
        'startUnix' => 3,
        'endUnix' => 3
      ]),
      workspaceId: '3f2c9a7e1b4d4c8e9a6f0b2d5e7c1a93'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/[^/]+/usage$#',
      rawurldecode($sent->getUri()->getPath())
    );
    parse_str($sent->getUri()->getQuery(), $query);
    $this->assertArrayHasKey('start_unix', $query);
    $this->assertArrayHasKey('end_unix', $query);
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
