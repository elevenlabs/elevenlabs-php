<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\CustomerSupport\Tags;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class TagsWireTest extends TestCase
{
    public function testListSendsWireRequest(): void
    {
        $transport = $this->transport(200, <<<'JSON'
{
    "results": [
        {
            "id": "test-value",
            "name": "test-value",
            "archived": true
        }
    ],
    "next_cursor": "test-value",
    "has_more": true
}
JSON);
        $sdk = new ElevenLabs(options: ['client' => $transport]);
        $sdk->customerSupport->tags->list(
  request: new \ElevenLabs\CustomerSupport\Tags\Requests\ListTagsRequest([
    'ids' => [],
    'includeArchived' => true,
    'pageSize' => 100,
    'cursor' => "cursor",
  ])
);

        $this->assertCount(1, $transport->requests);
        $sent = $transport->requests[0];
        $this->assertSame('GET', $sent->getMethod());
        $this->assertMatchesRegularExpression('#/v1/support/tags$#', rawurldecode($sent->getUri()->getPath()));
    }

    public function testCreateSendsWireRequest(): void
    {
        $transport = $this->transport(200, <<<'JSON'
{
    "id": "test-value",
    "name": "test-value",
    "archived": true
}
JSON);
        $sdk = new ElevenLabs(options: ['client' => $transport]);

$request = new \ElevenLabs\CustomerSupport\Tags\Requests\CreateTicketTagRequest([
  'name' => "name",
]);
        $sdk->customerSupport->tags->create(
  request: $request
);

        $this->assertCount(1, $transport->requests);
        $sent = $transport->requests[0];
        $this->assertSame('POST', $sent->getMethod());
        $this->assertMatchesRegularExpression('#/v1/support/tags$#', rawurldecode($sent->getUri()->getPath()));
        $this->assertStringStartsWith('application/json', $sent->getHeaderLine('Content-Type'));
        $this->assertNotNull(json_decode((string) $sent->getBody(), true));
    }

    public function testUpdateSendsWireRequest(): void
    {
        $transport = $this->transport(200, <<<'JSON'
{
    "id": "test-value",
    "name": "test-value",
    "archived": true
}
JSON);
        $sdk = new ElevenLabs(options: ['client' => $transport]);

$request = new \ElevenLabs\CustomerSupport\Tags\Requests\UpdateTicketTagRequest([
  'name' => "name",
  'archived' => false,
]);
        $sdk->customerSupport->tags->update(
  request: $request,
  tagId: "tag_id"
);

        $this->assertCount(1, $transport->requests);
        $sent = $transport->requests[0];
        $this->assertSame('PATCH', $sent->getMethod());
        $this->assertMatchesRegularExpression('#/v1/support/tags/[^/]+$#', rawurldecode($sent->getUri()->getPath()));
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

                return new \GuzzleHttp\Psr7\Response($this->status, ['Content-Type' => 'application/json'], $this->body);
            }
        };
    }
}
