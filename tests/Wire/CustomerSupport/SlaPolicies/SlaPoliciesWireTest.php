<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\CustomerSupport\SlaPolicies;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class SlaPoliciesWireTest extends TestCase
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
                  "name": "test-value",
                  "description": "test-value",
                  "targets": [
                      {
                          "metric": "first_response",
                          "priority": "low",
                          "duration_secs": 1
                      }
                  ],
                  "archived": true,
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
    $sdk->customerSupport->slaPolicies->list(
      request: new \ElevenLabs\CustomerSupport\SlaPolicies\Requests\ListSlaPoliciesRequest([
        'includeArchived' => false,
        'pageSize' => 100,
        'cursor' => 'cursor'
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/sla-policies$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testCreateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "id": "test-value",
          "name": "test-value",
          "description": "test-value",
          "targets": [
              {
                  "metric": "first_response",
                  "priority": "low",
                  "duration_secs": 1
              }
          ],
          "archived": true,
          "created_at_unix_secs": 1,
          "updated_at_unix_secs": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $slaMetric = \ElevenLabs\Types\SlaMetric::FirstResponse->value;

    $ticketPriority = \ElevenLabs\Types\TicketPriority::Low->value;

    $ticketSlaPolicyTargetInput = new \ElevenLabs\Types\TicketSlaPolicyTargetInput([
      'metric' => $slaMetric,
      'priority' => $ticketPriority,
      'durationSecs' => 6
    ]);

    $request = new \ElevenLabs\CustomerSupport\SlaPolicies\Requests\CreateTicketSlaPolicyRequest([
      'name' => 'name',
      'description' => 'description',
      'targets' => [$ticketSlaPolicyTargetInput]
    ]);
    $sdk->customerSupport->slaPolicies->create(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/sla-policies$#',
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
          "name": "test-value",
          "description": "test-value",
          "targets": [
              {
                  "metric": "first_response",
                  "priority": "low",
                  "duration_secs": 1
              }
          ],
          "archived": true,
          "created_at_unix_secs": 1,
          "updated_at_unix_secs": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->customerSupport->slaPolicies->get(policyId: 'policy_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/sla-policies/[^/]+$#',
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
          "name": "test-value",
          "description": "test-value",
          "targets": [
              {
                  "metric": "first_response",
                  "priority": "low",
                  "duration_secs": 1
              }
          ],
          "archived": true,
          "created_at_unix_secs": 1,
          "updated_at_unix_secs": 1
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $slaMetric = \ElevenLabs\Types\SlaMetric::FirstResponse->value;

    $ticketPriority = \ElevenLabs\Types\TicketPriority::Low->value;

    $ticketSlaPolicyTargetInput = new \ElevenLabs\Types\TicketSlaPolicyTargetInput([
      'metric' => $slaMetric,
      'priority' => $ticketPriority,
      'durationSecs' => 6
    ]);

    $request = new \ElevenLabs\CustomerSupport\SlaPolicies\Requests\UpdateTicketSlaPolicyRequest([
      'name' => 'name',
      'description' => 'description',
      'targets' => [$ticketSlaPolicyTargetInput],
      'archived' => false
    ]);
    $sdk->customerSupport->slaPolicies->update(request: $request, policyId: 'policy_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PATCH', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/support/sla-policies/[^/]+$#',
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
