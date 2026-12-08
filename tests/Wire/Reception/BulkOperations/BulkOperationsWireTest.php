<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\BulkOperations;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class BulkOperationsWireTest extends TestCase
{
  public function testListSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "bulk_operations": [
              {
                  "batch_id": "test-value",
                  "operation": "test-value",
                  "status": "pending",
                  "error": {
                      "code": "test-value",
                      "message": "test-value"
                  },
                  "counts": {
                      "total": 1,
                      "succeeded": 1,
                      "failed": 1,
                      "pending": 1
                  },
                  "created_at_unix": 1,
                  "updated_at_unix": 1,
                  "completed_at_unix": 1
              }
          ],
          "next_cursor": "test-value",
          "has_more": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->bulkOperations->list(
      request: new \ElevenLabs\Reception\BulkOperations\Requests\ListBulkOperationsRequest([
        'cursor' => 'cursor',
        'pageSize' => 20
      ])
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/bulk-operations$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testCreateSendsWireRequest(): void
  {
    $transport = $this->transport(
      202,
      <<<'JSON'
      {
          "batch_id": "test-value",
          "operation": "test-value",
          "status": "pending",
          "error": {
              "code": "test-value",
              "message": "test-value"
          },
          "counts": {
              "total": 1,
              "succeeded": 1,
              "failed": 1,
              "pending": 1
          },
          "created_at_unix": 1,
          "updated_at_unix": 1,
          "completed_at_unix": 1,
          "rows": [
              {
                  "row": 1,
                  "status": "pending",
                  "workspace_id": "test-value",
                  "error": {
                      "code": "test-value",
                      "message": "test-value"
                  },
                  "result": {
                      "key": "test-value"
                  }
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);

    $request = new \ElevenLabs\Reception\BulkOperations\Requests\CreateBulkOperationRequest([
      'operation' => 'operation',
      'idempotencyKey' => 'idempotency_key',
      'rows' => [[]]
    ]);
    $sdk->reception->bulkOperations->create(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/bulk-operations$#',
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
          "batch_id": "test-value",
          "operation": "test-value",
          "status": "pending",
          "error": {
              "code": "test-value",
              "message": "test-value"
          },
          "counts": {
              "total": 1,
              "succeeded": 1,
              "failed": 1,
              "pending": 1
          },
          "created_at_unix": 1,
          "updated_at_unix": 1,
          "completed_at_unix": 1,
          "rows": [
              {
                  "row": 1,
                  "status": "pending",
                  "workspace_id": "test-value",
                  "error": {
                      "code": "test-value",
                      "message": "test-value"
                  },
                  "result": {
                      "key": "test-value"
                  }
              }
          ]
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->bulkOperations->get(batchId: 'batch_id');

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/bulk-operations/[^/]+$#',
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
