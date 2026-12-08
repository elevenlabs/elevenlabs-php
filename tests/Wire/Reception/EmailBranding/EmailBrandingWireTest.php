<?php

declare(strict_types=1);

namespace ElevenLabs\Tests\Wire\Reception\EmailBranding;

use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ElevenLabs\ElevenLabs;

class EmailBrandingWireTest extends TestCase
{
  public function testGetSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "brand_color": "test-value",
          "button_text_color": "test-value",
          "language": "en"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $sdk->reception->emailBranding->get();

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('GET', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/email-branding$#',
      rawurldecode($sent->getUri()->getPath())
    );
  }

  public function testUpdateSendsWireRequest(): void
  {
    $transport = $this->transport(
      200,
      <<<'JSON'
      {
          "brand_color": "test-value",
          "button_text_color": "test-value",
          "language": "en"
      }
      JSON
    );
    $sdk = new ElevenLabs(options: ['client' => $transport]);
    $resellerEmailBrandingUpdateLanguage =
      \ElevenLabs\Reception\EmailBranding\Types\ResellerEmailBrandingUpdateLanguage::En->value;

    $request = new \ElevenLabs\Reception\EmailBranding\Requests\ResellerEmailBrandingUpdate([
      'brandColor' => '#d5C1b6',
      'buttonTextColor' => '#D4cdBf',
      'language' => $resellerEmailBrandingUpdateLanguage
    ]);
    $sdk->reception->emailBranding->update(request: $request);

    $this->assertCount(1, $transport->requests);
    $sent = $transport->requests[0];
    $this->assertSame('PUT', $sent->getMethod());
    $this->assertMatchesRegularExpression(
      '#/v1/reception/reseller/email-branding$#',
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
