<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\Workspaces\BillingPeriods;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class BillingPeriodsWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "workspaces": [
              {
                  "workspace_id": "test-value",
                  "business_name": "test-value",
                  "metadata": {
                      "key": "test-value"
                  },
                  "periods": [
                      {
                          "billing_cycle_id": "test-value",
                          "billing_period": "monthly_period",
                          "start_unix": 1,
                          "end_unix": 1,
                          "closed_by": "new_subscription",
                          "tier": {
                              "tier_id": "test-value",
                              "tier_name": "test-value",
                              "credits": 1,
                              "channel_pools": [
                                  {
                                      "channels": [
                                          "phone"
                                      ],
                                      "included_units": 1
                                  }
                              ]
                          },
                          "counters": {
                              "credits_used": 1,
                              "overage_credits": 1,
                              "channel_pools": [
                                  {
                                      "channels": [
                                          "phone"
                                      ],
                                      "units_used": 1
                                  }
                              ]
                          }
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
    $sdk->reception->workspaces->billingPeriods->list(
      request: new \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\ListBillingPeriodsRequest(
        [
          'periods' => 6,
          'endedAfterUnix' => 3,
          'cursor' => 'cursor',
          'pageSize' => 50
        ]
      )
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/billing-periods$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "workspace_id": "test-value",
          "business_name": "test-value",
          "metadata": {
              "key": "test-value"
          },
          "periods": [
              {
                  "billing_cycle_id": "test-value",
                  "billing_period": "monthly_period",
                  "start_unix": 1,
                  "end_unix": 1,
                  "closed_by": "new_subscription",
                  "tier": {
                      "tier_id": "test-value",
                      "tier_name": "test-value",
                      "credits": 1,
                      "channel_pools": [
                          {
                              "channels": [
                                  "phone"
                              ],
                              "included_units": 1
                          }
                      ]
                  },
                  "counters": {
                      "credits_used": 1,
                      "overage_credits": 1,
                      "channel_pools": [
                          {
                              "channels": [
                                  "phone"
                              ],
                              "units_used": 1
                          }
                      ]
                  }
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->workspaces->billingPeriods->get(
      request: new \ElevenLabs\Reception\Workspaces\BillingPeriods\Requests\GetBillingPeriodsRequest(
        [
          'periods' => 5,
          'endedAfterUnix' => 9
        ]
      ),
      workspaceId: '3f2c9a7e1b4d4c8e9a6f0b2d5e7c1a93'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/workspaces/[^/]+/billing-periods$#',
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
