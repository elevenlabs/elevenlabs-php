<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\Conversations;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class ConversationsWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "conversations": [
              {
                  "conversation_id": "test-value",
                  "workspace_id": "test-value",
                  "agent_id": "test-value",
                  "channel": "phone",
                  "direction": "inbound",
                  "call_sid": "test-value",
                  "status": "initiated",
                  "start_time_unix_secs": 1,
                  "call_duration_secs": 1,
                  "usage": {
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
                      "state": "within_allowance"
                  },
                  "analysis": {
                      "title": "test-value",
                      "summary": "test-value",
                      "intent": "test-value",
                      "priority": "emergency",
                      "is_spam": true
                  }
              }
          ],
          "next_cursor": "test-value",
          "has_more": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->conversations->list(
      request: new \ElevenLabs\Reception\Conversations\Requests\ListConversationsRequest([
        'agentId' => 'agent_id',
        'cursor' => 'cursor',
        'pageSize' => 30,
        'callStartAfterUnix' => 2,
        'callStartBeforeUnix' => 10,
        'xiWorkspaceId' => 'xi-workspace-id'
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/conversations$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "conversation_id": "test-value",
          "workspace_id": "test-value",
          "agent_id": "test-value",
          "channel": "phone",
          "direction": "inbound",
          "call_sid": "test-value",
          "status": "initiated",
          "start_time_unix_secs": 1,
          "call_duration_secs": 1,
          "usage": {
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
              "state": "within_allowance"
          },
          "analysis": {
              "title": "test-value",
              "summary": "test-value",
              "intent": "test-value",
              "priority": "emergency",
              "is_spam": true
          },
          "recording_available": true,
          "transcript": [
              {
                  "role": "receptionist",
                  "message": "test-value",
                  "time_in_call_secs": 1
              }
          ],
          "messages": [
              {
                  "message_id": "test-value",
                  "body": "test-value",
                  "from_name": "test-value",
                  "from_phone": "test-value",
                  "phone_verified": true,
                  "label": "test-value",
                  "priority": "emergency",
                  "created_at_unix": 1
              }
          ],
          "knowledge_gaps": [
              {
                  "knowledge_gap_id": "test-value",
                  "question": "test-value",
                  "answer": "test-value",
                  "status": "open",
                  "created_at_unix": 1
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->conversations->get(
      request: new \ElevenLabs\Reception\Conversations\Requests\GetConversationsRequest([
        'xiWorkspaceId' => 'xi-workspace-id'
      ]),
      conversationId: 'conversation_id'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/conversations/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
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
