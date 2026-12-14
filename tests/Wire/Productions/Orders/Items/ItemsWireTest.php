<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Productions\Orders\Items;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class ItemsWireTest extends TestCase
{
  public function testUpsertSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "item_id": "test-value",
          "quote": {
              "amount_usd": 1
          }
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $dubOrderItemRequestKind = \ElevenLabs\Types\DubOrderItemRequestKind::Dub->value;

    $dubOrderItemRequest = new \ElevenLabs\Types\DubOrderItemRequest([
      'kind' => $dubOrderItemRequestKind,
      'mediaId' => 'prodmedia_lm727mbbxwjo9h420zonqxj8zu',
      'sourceLanguage' => 'source_language',
      'destinationLanguages' => [],
      'includeCaptions' => false,
      'includeSourceCaptions' => false,
      'instructions' => 'instructions',
      'captionsSdh' => true
    ]);
    $orderItemRequestInput = \ElevenLabs\Types\OrderItemRequestInput::dub($dubOrderItemRequest);

    $upsertOrderItemRequest = new \ElevenLabs\Types\UpsertOrderItemRequest([
      'item' => $orderItemRequestInput,
      'itemId' => 'proditem_f4tz9uai2rdk14zoq9yw4t989j'
    ]);

    $request = new \ElevenLabs\Productions\Orders\Items\Requests\BodyUpsertOrderItemV1ProductionsOrdersOrderIdItemsPost(
      [
        'request' => $upsertOrderItemRequest
      ]
    );
    $sdk->productions->orders->items->upsert(
      request: $request,
      orderId: 'prodorder_i46w5xgt15ruu6zu0qechp7q8a'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('POST', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/productions/orders/[^/]+/items$#',
      rawurldecode($sent->getUri()->getPath())
    );
    $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
    $this->assertNotNull(json_decode((string) $sent->getBody(), true));
  }

  public function testRemoveSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "success": true
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->productions->orders->items->remove(
      orderId: 'prodorder_l9bo97m1huh7fmv7mx174ittp3',
      itemId: 'proditem_1rpaf06haiuchf2q7kjg3drgwk'
    );

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('DELETE', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/productions/orders/[^/]+/items/[^/]+$#',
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
