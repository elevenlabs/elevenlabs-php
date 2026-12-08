<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\CustomerSupport\Tickets;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class TicketsWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "results": [
              {
                  "id": "test-value",
                  "subject": "test-value",
                  "status": "open",
                  "priority": "low",
                  "requester": {
                      "id": "test-value",
                      "first_name": "test-value",
                      "last_name": "test-value",
                      "full_name": "test-value",
                      "email": "test-value"
                  },
                  "assignee": {
                      "type": "ai_agent",
                      "id": "test-value",
                      "name": "test-value"
                  },
                  "secondary_assignee": {
                      "type": "ai_agent",
                      "id": "test-value",
                      "name": "test-value"
                  },
                  "subscribers": [
                      {
                          "type": "human_agent",
                          "id": "test-value",
                          "name": "test-value",
                          "email": "test-value"
                      }
                  ],
                  "tag_ids": [
                      "test-value"
                  ],
                  "sla": {
                      "metric": "first_response",
                      "duration_secs": 1,
                      "started_at_unix_secs": 1,
                      "due_at_unix_secs": 1
                  },
                  "deadline_at_unix_secs": 1,
                  "created_at_unix_secs": 1,
                  "updated_at_unix_secs": 1
              }
          ],
          "next_cursor": "test-value",
          "has_more": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sortBy = \ElevenLabs\Types\TicketSortBy::UpdatedAt;
    $sortDirection = \ElevenLabs\Types\SortDirection::Asc;
    $sdk->customerSupport->tickets->list(
      request: new \ElevenLabs\CustomerSupport\Tickets\Requests\ListTicketsRequest([
        'pageSize' => 30,
        'cursor' => 'cursor',
        'search' => 'search',
        'status' => [],
        'priority' => [],
        'slaStatus' => [],
        'deadlineStatus' => [],
        'requesterUserId' => [],
        'assigneeId' => [],
        'tagIds' => [],
        'unassigned' => true,
        'sortBy' => $sortBy->value,
        'sortDirection' => $sortDirection->value
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/tickets$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testCreateSendsWireRequest(): void
  {
    $transport = $this->transport(
      201,
      <<<'JSON'
      {
          "id": "test-value",
          "subject": "test-value",
          "description": "test-value",
          "status": "open",
          "priority": "low",
          "requester": {
              "id": "test-value",
              "first_name": "test-value",
              "last_name": "test-value",
              "full_name": "test-value",
              "email": "test-value"
          },
          "tag_ids": [
              "test-value"
          ],
          "assignee": {
              "type": "ai_agent",
              "id": "test-value",
              "name": "test-value"
          },
          "secondary_assignee": {
              "type": "ai_agent",
              "id": "test-value",
              "name": "test-value"
          },
          "subscribers": [
              {
                  "type": "human_agent",
                  "id": "test-value",
                  "name": "test-value",
                  "email": "test-value"
              }
          ],
          "sla": {
              "metric": "first_response",
              "duration_secs": 1,
              "started_at_unix_secs": 1,
              "due_at_unix_secs": 1
          },
          "deadline_at_unix_secs": 1,
          "created_at_unix_secs": 1,
          "updated_at_unix_secs": 1,
          "events": [
              {
                  "id": "test-value",
                  "visibility": "public",
                  "author": {
                      "id": "test-value",
                      "first_name": "test-value",
                      "last_name": "test-value",
                      "full_name": "test-value",
                      "email": "test-value",
                      "type": "requester"
                  },
                  "created_at_unix_secs": 1,
                  "type": "message",
                  "body": "test-value"
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $ticketRequesterByUserIdRequestType =
      \ElevenLabs\Types\TicketRequesterByUserIdRequestType::UserId->value;

    $ticketRequesterByUserIdRequest = new \ElevenLabs\Types\TicketRequesterByUserIdRequest([
      'type' => $ticketRequesterByUserIdRequestType,
      'value' => 'value'
    ]);
    $createTicketRequestRequester = \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestRequester::userId(
      $ticketRequesterByUserIdRequest
    );

    $ticketRequesterAuthorRequestType =
      \ElevenLabs\Types\TicketRequesterAuthorRequestType::Requester->value;

    $ticketRequesterAuthorRequest = new \ElevenLabs\Types\TicketRequesterAuthorRequest([
      'type' => $ticketRequesterAuthorRequestType
    ]);
    $createTicketRequestAuthor = \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestAuthor::requester(
      $ticketRequesterAuthorRequest
    );

    $ticketPriority = \ElevenLabs\Types\TicketPriority::Low->value;

    $ticketAiAgentAssigneeRequestType =
      \ElevenLabs\Types\TicketAiAgentAssigneeRequestType::AiAgent->value;

    $ticketAiAgentAssigneeRequest = new \ElevenLabs\Types\TicketAiAgentAssigneeRequest([
      'type' => $ticketAiAgentAssigneeRequestType,
      'id' => 'id'
    ]);
    $createTicketRequestAssignee = \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestAssignee::aiAgent(
      $ticketAiAgentAssigneeRequest
    );

    $createTicketRequestSecondaryAssignee = \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketRequestSecondaryAssignee::aiAgent(
      $ticketAiAgentAssigneeRequest
    );

    $ticketSubscriberRequestType = \ElevenLabs\Types\TicketSubscriberRequestType::HumanAgent->value;

    $ticketSubscriberRequest = new \ElevenLabs\Types\TicketSubscriberRequest([
      'type' => $ticketSubscriberRequestType,
      'id' => 'id'
    ]);

    $request = new \ElevenLabs\CustomerSupport\Tickets\Requests\CreateTicketRequest([
      'requester' => $createTicketRequestRequester,
      'author' => $createTicketRequestAuthor,
      'subject' => 'subject',
      'description' => 'description',
      'priority' => $ticketPriority,
      'deadlineAtUnixSecs' => 6,
      'tagIds' => [],
      'assignee' => $createTicketRequestAssignee,
      'secondaryAssignee' => $createTicketRequestSecondaryAssignee,
      'subscribers' => []
    ]);
    $sdk->customerSupport->tickets->create(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/tickets$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testCreateMessageSendsWireRequest(): void
  {
    $transport = $this->transport(
      201,
      <<<'JSON'
      {
          "ticket_id": "test-value",
          "event": {
              "id": "test-value",
              "visibility": "public",
              "author": {
                  "id": "test-value",
                  "first_name": "test-value",
                  "last_name": "test-value",
                  "full_name": "test-value",
                  "email": "test-value",
                  "type": "requester"
              },
              "created_at_unix_secs": 1,
              "type": "message",
              "body": "test-value"
          }
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $ticketRequesterAuthorRequestType =
      \ElevenLabs\Types\TicketRequesterAuthorRequestType::Requester->value;

    $ticketRequesterAuthorRequest = new \ElevenLabs\Types\TicketRequesterAuthorRequest([
      'type' => $ticketRequesterAuthorRequestType
    ]);
    $createTicketMessageRequestAuthor = \ElevenLabs\CustomerSupport\Tickets\Types\CreateTicketMessageRequestAuthor::requester(
      $ticketRequesterAuthorRequest
    );

    $ticketEventVisibility = \ElevenLabs\Types\TicketEventVisibility::Public_->value;

    $ticketStatus = \ElevenLabs\Types\TicketStatus::Open->value;

    $request = new \ElevenLabs\CustomerSupport\Tickets\Requests\CreateTicketMessageRequest([
      'author' => $createTicketMessageRequestAuthor,
      'body' => 'body',
      'visibility' => $ticketEventVisibility,
      'status' => $ticketStatus
    ]);
    $sdk->customerSupport->tickets->createMessage(request: $request, ticketId: 'ticket_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/tickets/[^/]+/messages$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "id": "test-value",
          "subject": "test-value",
          "description": "test-value",
          "status": "open",
          "priority": "low",
          "requester": {
              "id": "test-value",
              "first_name": "test-value",
              "last_name": "test-value",
              "full_name": "test-value",
              "email": "test-value"
          },
          "tag_ids": [
              "test-value"
          ],
          "assignee": {
              "type": "ai_agent",
              "id": "test-value",
              "name": "test-value"
          },
          "secondary_assignee": {
              "type": "ai_agent",
              "id": "test-value",
              "name": "test-value"
          },
          "subscribers": [
              {
                  "type": "human_agent",
                  "id": "test-value",
                  "name": "test-value",
                  "email": "test-value"
              }
          ],
          "sla": {
              "metric": "first_response",
              "duration_secs": 1,
              "started_at_unix_secs": 1,
              "due_at_unix_secs": 1
          },
          "deadline_at_unix_secs": 1,
          "created_at_unix_secs": 1,
          "updated_at_unix_secs": 1,
          "events": [
              {
                  "id": "test-value",
                  "visibility": "public",
                  "author": {
                      "id": "test-value",
                      "first_name": "test-value",
                      "last_name": "test-value",
                      "full_name": "test-value",
                      "email": "test-value",
                      "type": "requester"
                  },
                  "created_at_unix_secs": 1,
                  "type": "message",
                  "body": "test-value"
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->customerSupport->tickets->get(ticketId: 'ticket_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/tickets/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testUpdateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "id": "test-value",
          "subject": "test-value",
          "description": "test-value",
          "status": "open",
          "priority": "low",
          "requester": {
              "id": "test-value",
              "first_name": "test-value",
              "last_name": "test-value",
              "full_name": "test-value",
              "email": "test-value"
          },
          "tag_ids": [
              "test-value"
          ],
          "assignee": {
              "type": "ai_agent",
              "id": "test-value",
              "name": "test-value"
          },
          "secondary_assignee": {
              "type": "ai_agent",
              "id": "test-value",
              "name": "test-value"
          },
          "subscribers": [
              {
                  "type": "human_agent",
                  "id": "test-value",
                  "name": "test-value",
                  "email": "test-value"
              }
          ],
          "sla": {
              "metric": "first_response",
              "duration_secs": 1,
              "started_at_unix_secs": 1,
              "due_at_unix_secs": 1
          },
          "deadline_at_unix_secs": 1,
          "created_at_unix_secs": 1,
          "updated_at_unix_secs": 1,
          "events": [
              {
                  "id": "test-value",
                  "visibility": "public",
                  "author": {
                      "id": "test-value",
                      "first_name": "test-value",
                      "last_name": "test-value",
                      "full_name": "test-value",
                      "email": "test-value",
                      "type": "requester"
                  },
                  "created_at_unix_secs": 1,
                  "type": "message",
                  "body": "test-value"
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $ticketStatus = \ElevenLabs\Types\TicketStatus::Open->value;

    $ticketPriority = \ElevenLabs\Types\TicketPriority::Low->value;

    $ticketAiAgentAssigneeRequestType =
      \ElevenLabs\Types\TicketAiAgentAssigneeRequestType::AiAgent->value;

    $ticketAiAgentAssigneeRequest = new \ElevenLabs\Types\TicketAiAgentAssigneeRequest([
      'type' => $ticketAiAgentAssigneeRequestType,
      'id' => 'id'
    ]);
    $updateTicketRequestAssignee = \ElevenLabs\CustomerSupport\Tickets\Types\UpdateTicketRequestAssignee::aiAgent(
      $ticketAiAgentAssigneeRequest
    );

    $updateTicketRequestSecondaryAssignee = \ElevenLabs\CustomerSupport\Tickets\Types\UpdateTicketRequestSecondaryAssignee::aiAgent(
      $ticketAiAgentAssigneeRequest
    );

    $ticketSubscriberRequestType = \ElevenLabs\Types\TicketSubscriberRequestType::HumanAgent->value;

    $ticketSubscriberRequest = new \ElevenLabs\Types\TicketSubscriberRequest([
      'type' => $ticketSubscriberRequestType,
      'id' => 'id'
    ]);

    $request = new \ElevenLabs\CustomerSupport\Tickets\Requests\UpdateTicketRequest([
      'subject' => 'subject',
      'status' => $ticketStatus,
      'priority' => $ticketPriority,
      'deadlineAtUnixSecs' => 1,
      'tagIds' => [],
      'assignee' => $updateTicketRequestAssignee,
      'secondaryAssignee' => $updateTicketRequestSecondaryAssignee,
      'subscribers' => []
    ]);
    $sdk->customerSupport->tickets->update(request: $request, ticketId: 'ticket_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PATCH', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/tickets/[^/]+$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testDeleteSendsWireRequest(): void
  {
    $transport = $this->transport(204, '');
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->customerSupport->tickets->delete(ticketId: 'ticket_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('DELETE', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/tickets/[^/]+$#',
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
